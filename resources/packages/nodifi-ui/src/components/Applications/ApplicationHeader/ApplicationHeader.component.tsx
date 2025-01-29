import { ApplicationHeaderMenu, ApplicationStatusStage, ApplicationType, PageTitle } from '@/components';
import { BugFeedbackDialog } from '@/components/common/BugFeedbackDialog/BugFeedbackDialog.component';
import { Modal } from '@/constants';
import { useApplication, useFeatureAccess, useGetLenderFlow, useModal, useRoleTree, useSubmitToLender } from '@/hooks';
import { useNotifications } from '@/providers';
import ArrowDropDown from '@mui/icons-material/ArrowDropDown';
import { Stack } from '@mui/material';
import { ComponentProps, MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export interface ApplicationHeaderProps extends ComponentProps<typeof Stack> {
  application?: string;
}

export const ApplicationHeader = ({ application, ...rest }: ApplicationHeaderProps): ReactElement => {
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);
  const { data: applicationData } = useApplication(application);
  const { data: roleTreeData } = useRoleTree(application);
  const { mutate: submitToLender, isLoading: isSubmittingToLender } = useSubmitToLender();
  const { data: lenderFlow, isFetching: isLenderFlowFetching } = useGetLenderFlow(application);
  const { addNotification } = useNotifications();
  const { isAccessible } = useFeatureAccess();
  const navigate = useNavigate();

  const [openChangeApplicationStatus] = useModal(Modal.ChangeApplicationStatusDialog);

  const handleOpenMenu = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  }, []);

  const handleSubmitToLender = useCallback(async () => {
    if (isAccessible('submitToLender')) {
      navigate(`/v2/applications/${applicationData?.guid}/submit-to-lender`);
    } else {
      submitToLender(
        {
          application,
        },
        {
          onSuccess: () => {
            addNotification({
              title: 'Details submitted to lender successfully.',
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
    }
  }, [applicationData?.guid, addNotification, isAccessible, application, navigate, submitToLender]);

  const handleEditApplication = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      navigate(`/v2/applications/${application}/${applicationData?.applicationFormType}`);
      handleClose(e);
    },
    [navigate, application, applicationData?.applicationFormType, handleClose]
  );

  const handleEditStatus = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      openChangeApplicationStatus();
      handleClose(e);
    },
    [handleClose, openChangeApplicationStatus]
  );

  const applicationActionsMap = useMemo(
    () => [
      ...(isAccessible('canSelectIntegrations')
        ? [{
          label: 'Submit To Lender',
          onClick: handleSubmitToLender,
          disabled: isLenderFlowFetching || isSubmittingToLender || !lenderFlow?.flow,
          loading: isLenderFlowFetching || isSubmittingToLender,
          tooltip: lenderFlow?.message,
        }]
        : []),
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
      handleSubmitToLender,
      handleOpenMenu,
      handleEditApplication,
      isAccessible,
      isLenderFlowFetching,
      isSubmittingToLender,
      lenderFlow,
    ]
  );

  const title = useMemo(
    () => (roleTreeData?.consolidatedGroupName ? roleTreeData?.consolidatedGroupName : applicationData?.name),
    [applicationData?.name, roleTreeData?.consolidatedGroupName]
  );

  return (
    <Stack>
      <Stack {...rest}>
        <PageTitle
          title={title}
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
        <ApplicationHeaderMenu anchor={anchorEl} handleClose={handleClose} />
      </Stack>

      <BugFeedbackDialog />
    </Stack>
  );
};
