import {
  ChangeApplicationStatusDialog,
  ChangeApplicationTypeDialog,
  ConfigurePrintApplicationForBusinessApplicant,
  SendFactFindDialog,
  SendPrivacyPolicyAndCreditGuideDialog,
  SubmitCoPilotDialog,
} from '@/components';
import { Modal } from '@/constants';
import {
  useApplication,
  useApplicationType,
  useFeatureAccess,
  useModal,
  usePrintApplication,
  usePrintIndividualApplication,
} from '@/hooks';
import { EnablementEnumsComplianceDocumentType, EnumsCrm, NodifiEnumApplicantType } from '@/types/enums';
import BugReportOutlined from '@mui/icons-material/BugReportOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import PrintOutlined from '@mui/icons-material/PrintOutlined';
import SwapHoriz from '@mui/icons-material/SwapHoriz';
import { CircularProgress, ListItemIcon, ListItemText, Menu, MenuItem, MenuItemProps } from '@mui/material';
import { MouseEvent, useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

type ApplicationHeaderMenuAction = Pick<MenuItemProps, 'onClick' | 'disabled' | 'divider'> & {
  label: string;
  icon: JSX.Element;
  listItemSx?: MenuItemProps['sx'];
};

export const ApplicationHeaderMenu = ({
  anchor,
  handleClose,
}: {
  anchor: HTMLElement | null;
  handleClose: (e: MouseEvent<HTMLElement>) => void;
}) => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { isCommercial } = useApplicationType();
  const { mutateAsync: printApplication, isLoading: isGeneratingPdf } = usePrintApplication(application);
  const { mutateAsync: printIndividualApplication, isLoading: isPrintingIndividualPdf } =
    usePrintIndividualApplication(application);
  const [openChangeApplicationType, , isChangeApplicationTypeOpen] = useModal(Modal.ChangeApplicationTypeDialog);
  const [openFactFind] = useModal(Modal.SendFactFindDialog);
  const [openPrivacyPolicyAndCreditGuide] = useModal(Modal.SendPrivacyPolicyAndCreditGuideDialog);
  const [openBugFeedbackDialog] = useModal(Modal.BugFeedbackDialog);
  const [openSubmitCoPilotDialog] = useModal(Modal.SubmitCoPilotDialog);
  const [openConfigurePrintApplicationPdfForBusinessApplicantDialog] = useModal(
    Modal.ConfigurePrintApplicationForBusinessApplicantDialog
  );

  const { isAccessible, currentUser } = useFeatureAccess();
  const navigate = useNavigate();

  const handleSubmitCoPilotApplication = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openSubmitCoPilotDialog();
      handleClose(e);
    },
    [handleClose, openSubmitCoPilotDialog]
  );

  const handleNewPrintApplication = useCallback(
    async (e: MouseEvent<HTMLElement>) => {
      if (applicationData?.applicantType === NodifiEnumApplicantType.Business) {
        openConfigurePrintApplicationPdfForBusinessApplicantDialog();
      } else {
        const { uri } = await printIndividualApplication();
        window.open(uri, '_blank');
      }
      handleClose(e);
    },
    [
      applicationData,
      handleClose,
      openConfigurePrintApplicationPdfForBusinessApplicantDialog,
      printIndividualApplication,
    ]
  );

  const handlePrintApplication = useCallback(
    async (e: MouseEvent<HTMLElement>) => {
      const { uri } = await printApplication();
      window.open(uri, '_blank');
      handleClose(e);
    },
    [printApplication, handleClose]
  );

  const handleChangeApplicationType = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openChangeApplicationType();
      handleClose(e);
    },
    [openChangeApplicationType, handleClose]
  );

  const handleOpenBugFeedbackDialog = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openBugFeedbackDialog();
      handleClose(e);
    },
    [openBugFeedbackDialog, handleClose]
  );

  const handleSendFactFind = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openFactFind();
      handleClose(e);
    },
    [openFactFind, handleClose]
  );

  const handleSendPrivacyAndCreditGuide = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openPrivacyPolicyAndCreditGuide();
      handleClose(e);
    },
    [openPrivacyPolicyAndCreditGuide, handleClose]
  );

  const handleGenerateCpdd = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      navigate('./cpdd');
      handleClose(e);
    },
    [navigate, handleClose]
  );

  const handleSendBid = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      navigate('./bid');
      handleClose(e);
    },
    [navigate, handleClose]
  );

  const applicationHeaderMenuActions: ApplicationHeaderMenuAction[] = useMemo(() => {
    if (isCommercial) {
      return [
        {
          label: applicationData?.isCommercial ? 'Send Privacy' : 'Send Privacy and CG&Q',
          onClick: handleSendPrivacyAndCreditGuide,
          icon: <DescriptionOutlined />,
        },
        ...(applicationData?.crm !== EnumsCrm.MyCRM
          ? [
              {
                label: 'Change Application Type',
                onClick: handleChangeApplicationType,
                disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
                icon: <SwapHoriz />,
              },
            ]
          : []),
        {
          label: 'Bugs and Feedback',
          onClick: handleOpenBugFeedbackDialog,
          icon: <BugReportOutlined color={'info'} />,
          listItemSx: {
            '& .MuiListItemText-primary': {
              color: (theme) => theme.palette.info.main,
            },
          },
        },
      ];
    }

    return [
      {
        label: 'Send Fact Find',
        onClick: handleSendFactFind,
        icon: <DescriptionOutlined />,
      },
      {
        label: applicationData?.isCommercial ? 'Send Privacy' : 'Send Privacy and CG&Q',
        disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
        onClick: handleSendPrivacyAndCreditGuide,
        icon: <DescriptionOutlined />,
      },
      ...(isAccessible('enablementV2') &&
      applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Cpdd
        ? [
            {
              label: 'Generate CPD Document',
              disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
              onClick: handleGenerateCpdd,
              icon: <DescriptionOutlined />,
            },
          ]
        : []),
      ...(isAccessible('enablementV2') &&
      applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid
        ? [
            {
              label: 'Send BID Document',
              disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
              onClick: handleSendBid,
              icon: <DescriptionOutlined />,
            },
          ]
        : []),
      {
        label: 'Print Application',
        onClick: handlePrintApplication,
        icon: isGeneratingPdf ? <CircularProgress size={24} sx={{ ml: 0.2 }} /> : <PrintOutlined />,
        disabled: isGeneratingPdf || applicationData?.applicationUserContext?.isEditApplicationDisabled,
      },
      {
        label: 'Print Application - New',
        onClick: handleNewPrintApplication,
        icon: isPrintingIndividualPdf ? <CircularProgress size={24} sx={{ ml: 0.2 }} /> : <PrintOutlined />,
        disabled: isPrintingIndividualPdf || applicationData?.applicationUserContext?.isEditApplicationDisabled,
        divider: true,
      },
      {
        label: 'Change Application Type',
        onClick: handleChangeApplicationType,
        icon: <SwapHoriz />,
        disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
      },
      ...(!!applicationData?.applicationUserContext?.isCoPilotReferredBy ||
      !!currentUser?.user?.defaultGroup?.canSubmitCoPilot
        ? [
            {
              label: 'Submit CoPilot Application',
              onClick: handleSubmitCoPilotApplication,
              icon: <DescriptionOutlined />,
              disabled:
                !applicationData?.loan?.financeForBusiness ||
                applicationData?.applicationUserContext?.isEditApplicationDisabled,
            },
          ]
        : []),
      {
        label: 'Bugs and Feedback',
        onClick: handleOpenBugFeedbackDialog,
        icon: <BugReportOutlined color={'info'} />,
        listItemSx: {
          '& .MuiListItemText-primary': {
            color: (theme) => theme.palette.info.main,
          },
        },
      },
    ];
  }, [
    applicationData?.complianceDocumentType,
    applicationData?.crm,
    applicationData?.isCommercial,
    applicationData?.applicationUserContext?.isCoPilotReferredBy,
    applicationData?.applicationUserContext?.isEditApplicationDisabled,
    applicationData?.loan?.financeForBusiness,
    currentUser?.user?.defaultGroup?.canSubmitCoPilot,
    handleChangeApplicationType,
    handleGenerateCpdd,
    handleNewPrintApplication,
    handleOpenBugFeedbackDialog,
    handlePrintApplication,
    handleSendBid,
    handleSendFactFind,
    handleSendPrivacyAndCreditGuide,
    handleSubmitCoPilotApplication,
    isAccessible,
    isCommercial,
    isGeneratingPdf,
    isPrintingIndividualPdf,
  ]);

  return (
    <>
      <Menu
        anchorEl={anchor}
        open={Boolean(anchor)}
        onClose={handleClose}
        slotProps={{
          paper: {
            sx: {
              minWidth: 260,
            },
          },
        }}
      >
        {applicationHeaderMenuActions.map((action, index) => (
          <MenuItem key={index} onClick={action.onClick} disabled={action.disabled} divider={action.divider}>
            <ListItemIcon>{action.icon}</ListItemIcon>
            <ListItemText sx={action.listItemSx}>{action.label}</ListItemText>
          </MenuItem>
        ))}
      </Menu>

      <ChangeApplicationTypeDialog
        isMyCRMContext={applicationData?.crm === EnumsCrm.MyCRM}
        isCoPilot={!!applicationData?.isCoPilot}
        open={isChangeApplicationTypeOpen}
      />
      <ChangeApplicationStatusDialog />
      <SendFactFindDialog application={application} />
      <SendPrivacyPolicyAndCreditGuideDialog application={application} isCommercial={!!applicationData?.isCommercial} />
      <SubmitCoPilotDialog application={application} />
      <ConfigurePrintApplicationForBusinessApplicant />
    </>
  );
};
