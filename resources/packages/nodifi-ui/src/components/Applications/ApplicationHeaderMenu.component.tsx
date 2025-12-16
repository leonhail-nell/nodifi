import AccountBalanceOutlinedIcon from '@mui/icons-material/AccountBalanceOutlined';
import BugReportOutlined from '@mui/icons-material/BugReportOutlined';
import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import PrintOutlined from '@mui/icons-material/PrintOutlined';
import PrivacyTipOutlinedIcon from '@mui/icons-material/PrivacyTipOutlined';
import QuizOutlinedIcon from '@mui/icons-material/QuizOutlined';
import SwapHoriz from '@mui/icons-material/SwapHoriz';
import UploadFileOutlinedIcon from '@mui/icons-material/UploadFileOutlined';
import {
  CircularProgress,
  ListItemIcon,
  ListItemText,
  Menu,
  MenuItem,
  MenuItemProps,
  Stack,
  Tooltip,
} from '@mui/material';
import { EnablementEnumsComplianceDocumentType, EnumsCrm, NodifiEnumApplicantType } from '@nodifi/types';
import { MouseEvent, ReactElement, useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';
import { Modal } from '../../constants';
import {
  useApplication,
  useApplicationType,
  useBugReport,
  useFeatureAccess,
  useModal,
  usePrintIndividualApplication,
} from '../../hooks';
import { ChangeApplicationOwnerDialog } from './ChangeApplicationOwnerDialog.component';
import { ChangeApplicationStatusDialog } from './ChangeApplicationStatusDialog.component';
import { ChangeApplicationTypeDialog } from './ChangeApplicationTypeDialog.component';
import { ConfigurePrintApplicationForBusinessApplicant } from './ConfigurePrintApplicationForBusinessApplicantDialog.component';
import { DirectIntegrationsDrawer } from './DirectIntegrations/DirectIntegrationsDrawer.component';
import { DocumentCollectionRequestsDrawer } from './DocumentCollectionRequestsDrawer/DocumentCollectionRequestsDrawer.component';
import { GenerateBrokerAcknowledgementDialog } from './GenerateBrokerAcknowledgementDialog.component';
import { SendBankStatementRequestDrawer } from './SendBankStatementRequestDrawer/SendBankStatementRequestDrawer.component';
import { SendFactFindDialog } from './SendFactFindDialog.component';
import { SendPrivacyPolicyAndCreditGuideDialog } from './SendPrivacyPolicyAndCreditGuideDialog.component';
import { SubmitCoPilotDialog } from './SubmitCoPilotDialog.component';

type ApplicationHeaderMenuAction = Pick<MenuItemProps, 'onClick' | 'disabled' | 'divider'> & {
  label: string;
  icon: ReactElement;
  listItemSx?: MenuItemProps['sx'];
  tooltip?: string;
};

export const ApplicationHeaderMenu = ({
  anchor,
  handleClose,
}: {
  anchor: HTMLElement | null;
  handleClose: (e: MouseEvent<HTMLElement>) => void;
}) => {
  const { application } = useParams();
  const { bugReportUrl } = useBugReport();
  const { data: applicationData } = useApplication(application);
  const { isCommercial } = useApplicationType();
  const { mutateAsync: printIndividualApplication, isLoading: isPrintingIndividualPdf } =
    usePrintIndividualApplication(application);
  const [openChangeApplicationType, , isChangeApplicationTypeOpen] = useModal(Modal.ChangeApplicationTypeDialog);
  const [openFactFind] = useModal(Modal.SendFactFindDialog);
  const [openPrivacyPolicyAndCreditGuide] = useModal(Modal.SendPrivacyPolicyAndCreditGuideDialog);
  const [openBrokerAcknowledgement] = useModal(Modal.GenerateBrokerAcknowledgementDialog);
  const [openBankStatementRequest] = useModal(Modal.SendBankStatementRequestDrawer);
  const [openClientDocumentRequest] = useModal(Modal.DocumentCollectionRequestsDrawer);

  const [openSubmitCoPilotDialog] = useModal(Modal.SubmitCoPilotDialog);
  const [openConfigurePrintApplicationPdfForBusinessApplicantDialog] = useModal(
    Modal.ConfigurePrintApplicationForBusinessApplicantDialog
  );

  const { currentUser } = useFeatureAccess();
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

  const handleChangeApplicationType = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openChangeApplicationType();
      handleClose(e);
    },
    [openChangeApplicationType, handleClose]
  );

  const handleRedirectBugReport = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      window.open(bugReportUrl, '_blank', 'noreferrer');
      handleClose(e);
    },
    [bugReportUrl, handleClose]
  );

  const handleSendFactFind = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openFactFind();
      handleClose(e);
    },
    [openFactFind, handleClose]
  );

  const handleClientPortalAccess = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      navigate('./client-portal-configuration');
      handleClose(e);
    },
    [navigate, handleClose]
  );

  const handleSendPrivacyAndCreditGuide = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openPrivacyPolicyAndCreditGuide();
      handleClose(e);
    },
    [openPrivacyPolicyAndCreditGuide, handleClose]
  );

  const handleGenerateBrokerAcknowledgement = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openBrokerAcknowledgement();
      handleClose(e);
    },
    [openBrokerAcknowledgement, handleClose]
  );

  const handleSendBankStatementRequest = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openBankStatementRequest();
      handleClose(e);
    },
    [openBankStatementRequest, handleClose]
  );

  const handleClientDocumentRequest = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openClientDocumentRequest();
      handleClose(e);
    },
    [openClientDocumentRequest, handleClose]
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
          label: 'Send Privacy',
          disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
          onClick: handleSendPrivacyAndCreditGuide,
          icon: <PrivacyTipOutlinedIcon />,
        },
        ...(currentUser?.user?.defaultGroup?.showBrokerAcknowledgement
          ? [
              {
                label: 'Send Broker Acknowledgement',
                onClick: handleGenerateBrokerAcknowledgement,
                icon: <DescriptionOutlined />,
              },
            ]
          : []),
        ...(applicationData?.crm !== EnumsCrm.MyCRM
          ? [
              {
                label: 'Change Application Type',
                onClick: handleChangeApplicationType,
                disabled: applicationData?.applicationUserContext?.isChangeApplicationTypeDisabled,
                icon: <SwapHoriz />,
              },
            ]
          : []),
        {
          label: 'Bug Report',
          onClick: handleRedirectBugReport,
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
        label: applicationData?.isCommercial ? 'Send Privacy' : 'Send Privacy and CG&Q',
        disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
        onClick: handleSendPrivacyAndCreditGuide,
        icon: <PrivacyTipOutlinedIcon />,
      },
      ...(applicationData?.applicationUserContext?.isBankStatementsAvailable
        ? [
            {
              label: 'Bank Statements',
              onClick: handleSendBankStatementRequest,
              icon: <AccountBalanceOutlinedIcon />,
              disabled: applicationData?.applicationUserContext?.isBankStatementsDisabled,
              ...(applicationData?.closed ? { tooltip: 'Application status is Closed' } : {}),
            },
          ]
        : []),
      ...(!currentUser?.user.features.clientPortal
        ? [
            {
              disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
              label: 'Send Fact Find',
              onClick: handleSendFactFind,
              icon: <QuizOutlinedIcon />,
            },
          ]
        : []),
      ...(applicationData?.applicationUserContext?.isDocumentCollectionAvailable
        ? [
            {
              label: 'Client Document Request',
              onClick: handleClientDocumentRequest,
              icon: <UploadFileOutlinedIcon />,
              disabled: applicationData?.applicationUserContext?.isDocumentCollectionDisabled,
              ...(applicationData?.applicationUserContext?.isDocumentCollectionDisabled
                ? { tooltip: 'Application status is Closed' }
                : {}),
            },
          ]
        : []),
      ...(currentUser?.user.features.clientPortal
        ? [
            {
              label: 'Client Portal Access',
              onClick: handleClientPortalAccess,
              icon: <QuizOutlinedIcon />,
            },
          ]
        : []),
      ...(currentUser?.user?.defaultGroup?.showBrokerAcknowledgement && applicationData?.isCommercial
        ? [
            {
              label: 'Send Broker Acknowledgement',
              onClick: handleGenerateBrokerAcknowledgement,
              icon: <DescriptionOutlined />,
            },
          ]
        : []),
      ...(applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Cpdd
        ? [
            {
              label: 'Generate CPD Document',
              disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
              onClick: handleGenerateCpdd,
              icon: <DescriptionOutlined />,
            },
          ]
        : []),
      ...(applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid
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
        onClick: handleNewPrintApplication,
        icon: isPrintingIndividualPdf ? <CircularProgress size={24} sx={{ ml: 0.2 }} /> : <PrintOutlined />,
        disabled: isPrintingIndividualPdf,
        divider: true,
      },
      {
        label: 'Change Application Type',
        onClick: handleChangeApplicationType,
        icon: <SwapHoriz />,
        disabled: applicationData?.applicationUserContext?.isChangeApplicationTypeDisabled,
      },
      ...(!applicationData?.applicationUserContext?.isCoPilotReferredBy &&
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
        label: 'Bug Report',
        onClick: handleRedirectBugReport,
        icon: <BugReportOutlined color={'info'} />,
        listItemSx: {
          '& .MuiListItemText-primary': {
            color: (theme) => theme.palette.info.main,
          },
        },
      },
    ];
  }, [
    isCommercial,
    applicationData?.isCommercial,
    applicationData?.applicationUserContext?.isEditApplicationDisabled,
    applicationData?.applicationUserContext?.isBankStatementsAvailable,
    applicationData?.applicationUserContext?.isBankStatementsDisabled,
    applicationData?.applicationUserContext?.isDocumentCollectionAvailable,
    applicationData?.applicationUserContext?.isCoPilotReferredBy,
    applicationData?.applicationUserContext?.isDocumentCollectionDisabled,
    applicationData?.applicationUserContext?.isChangeApplicationTypeDisabled,
    applicationData?.complianceDocumentType,
    applicationData?.loan?.financeForBusiness,
    applicationData?.crm,
    applicationData?.closed,
    handleSendPrivacyAndCreditGuide,
    handleSendBankStatementRequest,
    handleSendFactFind,
    handleClientDocumentRequest,
    currentUser?.user.features.clientPortal,
    currentUser?.user?.defaultGroup?.showBrokerAcknowledgement,
    currentUser?.user?.defaultGroup?.canSubmitCoPilot,
    handleClientPortalAccess,
    handleGenerateBrokerAcknowledgement,
    handleGenerateCpdd,
    handleSendBid,
    handleNewPrintApplication,
    isPrintingIndividualPdf,
    handleChangeApplicationType,
    handleSubmitCoPilotApplication,
    handleRedirectBugReport,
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
          <Tooltip title={action.tooltip} placement="auto" arrow key={index}>
            <Stack component={'li'}>
              <MenuItem onClick={action.onClick} disabled={action.disabled} divider={action.divider} component={`span`}>
                <ListItemIcon sx={{ color: 'text.secondary' }}>{action.icon}</ListItemIcon>
                <ListItemText sx={action.listItemSx}>{action.label}</ListItemText>
              </MenuItem>
            </Stack>
          </Tooltip>
        ))}
      </Menu>

      <ChangeApplicationTypeDialog
        isMyCRMContext={applicationData?.crm === EnumsCrm.MyCRM}
        isCoPilot={!!applicationData?.isCoPilot}
        open={isChangeApplicationTypeOpen}
      />
      <ChangeApplicationStatusDialog />
      <ChangeApplicationOwnerDialog application={application} ownerId={applicationData?.ownerId} />
      <SendBankStatementRequestDrawer />
      <DirectIntegrationsDrawer />
      <DocumentCollectionRequestsDrawer />
      <SendFactFindDialog application={application} />
      <SendPrivacyPolicyAndCreditGuideDialog application={application} isCommercial={!!applicationData?.isCommercial} />
      <GenerateBrokerAcknowledgementDialog application={application} />
      <SubmitCoPilotDialog application={application} />
      <ConfigurePrintApplicationForBusinessApplicant />
    </>
  );
};
