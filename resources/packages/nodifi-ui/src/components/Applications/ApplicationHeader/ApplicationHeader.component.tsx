import {
  ApplicationStatusStage,
  ApplicationType,
  ChangeApplicationStatusDialog,
  ChangeApplicationTypeDialog,
  PageTitle,
  SendFactFindDialog,
  SendPrivacyPolicyAndCreditGuideDialog,
} from '@/components';
import { BugFeedbackDialog } from '@/components/common/BugFeedbackDialog/BugFeedbackDialog.component';
import { Modal } from '@/constants';
import {
  useApplication,
  useFeatureAccess,
  useGetLenderFlow,
  useModal,
  usePrintApplication,
  useSubmitToLender,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { EnablementEnumsComplianceDocumentType, NodifiEnumValuesApplicationStatus } from '@/types/enums';
import { ArrowDropDown, BugReportOutlined, DescriptionOutlined, PrintOutlined, SwapHoriz } from '@mui/icons-material';
import { CircularProgress, ListItemIcon, ListItemText, Menu, MenuItem, Stack } from '@mui/material';
import { ComponentProps, MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export interface ApplicationHeaderProps extends ComponentProps<typeof Stack> {
  application?: string;
}

export const ApplicationHeader = ({ application, ...rest }: ApplicationHeaderProps): ReactElement => {
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);
  const { data: applicationData } = useApplication(application);
  const { mutateAsync: printApplication, isLoading: isGeneratingPdf } = usePrintApplication(application);
  const { mutate: submitToLender, isLoading: isSubmittingToLender } = useSubmitToLender();
  const { data: lenderFlow, isFetching: isLenderFlowFetching } = useGetLenderFlow(application);
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const { isAccessible } = useFeatureAccess();

  const [openChangeApplicationType, , isChangeApplicationTypeOpen] = useModal(Modal.ChangeApplicationTypeDialog);
  const [openChangeApplicationStatus] = useModal(Modal.ChangeApplicationStatusDialog);
  const [openFactFind] = useModal(Modal.SendFactFindDialog);
  const [openPrivacyPolicyAndCreditGuide] = useModal(Modal.SendPrivacyPolicyAndCreditGuideDialog);
  const [openBugFeedbackDialog] = useModal(Modal.BugFeedbackDialog);

  const handleOpenMenu = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  }, []);

  const handleSubmitToLender = useCallback(async () => {
    submitToLender(
      {
        application,
      },
      {
        onSuccess: () => {
          addNotification({
            title: 'Details submitted to lender successfully!',
            severity: 'success',
          });
        },
        onError: () => {
          addNotification({
            title: 'Failed to submit details to lender.',
            severity: 'error',
          });
        },
      }
    );
  }, [addNotification, application, submitToLender]);

  const handleEditApplication = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      navigate(`/v2/applications/${application}`);
      handleClose(e);
    },
    [navigate, application, handleClose]
  );

  const handleEditStatus = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openChangeApplicationStatus();
      handleClose(e);
    },
    [handleClose, openChangeApplicationStatus]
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

  const applicationActionsMap = useMemo(
    () => [
      {
        label: 'Submit To Lender',
        onClick: handleSubmitToLender,
        disabled: isLenderFlowFetching || isSubmittingToLender || !lenderFlow?.flow,
        loading: isLenderFlowFetching || isSubmittingToLender,
        tooltip: lenderFlow?.message,
      },
      {
        label: 'Edit Application',
        onClick: handleEditApplication,
      },
      {
        label: 'More',
        endIcon: ArrowDropDown,
        onClick: handleOpenMenu,
      },
    ],
    [
      handleOpenMenu,
      handleSubmitToLender,
      handleEditApplication,
      isLenderFlowFetching,
      isSubmittingToLender,
      lenderFlow,
    ]
  );

  const isApplicationClosed = useMemo(
    () =>
      applicationData?.status === NodifiEnumValuesApplicationStatus.ClosedWon ||
      applicationData?.status === NodifiEnumValuesApplicationStatus.ClosedLost,
    [applicationData]
  );

  return (
    <Stack>
      <Stack {...rest}>
        <PageTitle
          title={applicationData?.name}
          subtitle={<ApplicationType applicationType={applicationData?.applicationType} />}
          actions={applicationActionsMap}
          subaction={
            <ApplicationStatusStage
              status={applicationData?.status}
              stage={applicationData?.stage}
              onClick={handleEditStatus}
            />
          }
        />
        <Menu
          anchorEl={anchorEl}
          open={Boolean(anchorEl)}
          onClose={handleClose}
          slotProps={{
            paper: {
              sx: {
                minWidth: 260,
              },
            },
          }}
        >
          <MenuItem onClick={handleSendFactFind}>
            <ListItemIcon>
              <DescriptionOutlined />
            </ListItemIcon>
            <ListItemText>Send Fact Find</ListItemText>
          </MenuItem>
          <MenuItem onClick={handleSendPrivacyAndCreditGuide}>
            <ListItemIcon>
              <DescriptionOutlined />
            </ListItemIcon>
            <ListItemText>{applicationData?.isCommercial ? 'Send Privacy' : 'Send Privacy and CG&Q'}</ListItemText>
          </MenuItem>
          {isAccessible('enablementV2') &&
            applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Cpdd && (
              <MenuItem onClick={handleGenerateCpdd}>
                <ListItemIcon>
                  <DescriptionOutlined />
                </ListItemIcon>
                <ListItemText>Generate CPD Document</ListItemText>
              </MenuItem>
            )}
          {isAccessible('enablementV2') &&
            applicationData?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid && (
              <MenuItem onClick={handleSendBid}>
                <ListItemIcon>
                  <DescriptionOutlined />
                </ListItemIcon>
                <ListItemText>Send BID Document</ListItemText>
              </MenuItem>
            )}
          <MenuItem onClick={handlePrintApplication} divider>
            <ListItemIcon>
              {isGeneratingPdf ? <CircularProgress size={20} sx={{ ml: 0.2 }} /> : <PrintOutlined />}
            </ListItemIcon>
            <ListItemText>Print Application</ListItemText>
          </MenuItem>
          <MenuItem disabled={isApplicationClosed} onClick={handleChangeApplicationType}>
            <ListItemIcon>
              <SwapHoriz />
            </ListItemIcon>
            <ListItemText>Change Application Type</ListItemText>
          </MenuItem>
          <MenuItem onClick={handleOpenBugFeedbackDialog}>
            <ListItemIcon>
              <BugReportOutlined color={'info'} />
            </ListItemIcon>
            <ListItemText
              sx={{
                '& .MuiListItemText-primary': {
                  color: (theme) => theme.palette.info.main,
                },
              }}
            >
              Bugs and Feedback
            </ListItemText>
          </MenuItem>
        </Menu>
      </Stack>

      <BugFeedbackDialog />

      <ChangeApplicationTypeDialog open={isChangeApplicationTypeOpen} />
      <ChangeApplicationStatusDialog />
      <SendFactFindDialog application={application} />
      <SendPrivacyPolicyAndCreditGuideDialog application={application} isCommercial={!!applicationData?.isCommercial} />
    </Stack>
  );
};
