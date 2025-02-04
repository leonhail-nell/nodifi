import { ApplicationHeaderMenu, ApplicationStatusStage, ApplicationType, PageTitle } from '@/components';
import { BugFeedbackDialog } from '@/components/common/BugFeedbackDialog/BugFeedbackDialog.component';
import { Modal } from '@/constants';
import { useApplication, useFeatureAccess, useGetLenderFlow, useModal, useRoleTree, useSubmitToLender } from '@/hooks';
import { useNotifications } from '@/providers';
import ArrowDropDown from '@mui/icons-material/ArrowDropDown';
import { Stack } from '@mui/material';
import { ComponentProps, MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { EnumsApplicationsApplicationFormType } from "@/types/enums";
import { LendersWithoutFlow } from "@/constants/lenders";

export interface ApplicationHeaderProps extends ComponentProps<typeof Stack> {
  application?: string;
}

export const ApplicationHeader = ({ application, ...rest }: ApplicationHeaderProps): ReactElement => {
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);
  const { data: applicationData } = useApplication(application);
  const { data: roleTreeData } = useRoleTree(application);
  const { mutate: submitToLender, isLoading: isSubmittingToLender } = useSubmitToLender();
  const { data: lenderFlow, isFetching: isLenderFlowFetching } = useGetLenderFlow(
    application,
    !applicationData?.applicationUserContext?.isCoPilotReferredBy
  );
  const { isAccessible } = useFeatureAccess();
  const { addNotification } = useNotifications();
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

  const showSubmitToLenderButton = useMemo(() => {
      return isAccessible('canSelectIntegrations')
          && applicationData?.applicationFormType !== EnumsApplicationsApplicationFormType.Commercial
          && !applicationData?.applicationUserContext?.isCoPilotReferredBy
  }, [applicationData?.applicationFormType, applicationData?.applicationUserContext?.isCoPilotReferredBy, isAccessible]);

  const shouldNotRedirectToLenderFlow = useMemo(() => {
      return LendersWithoutFlow.includes(applicationData?.loan?.lender?.slug ?? '')
  }, [applicationData?.loan?.lender?.slug]);

  const handleSubmitToLender = useCallback(async () => {
    if (shouldNotRedirectToLenderFlow) {
      submitToLender(
          {
            application,
          },
          {
            onSuccess: () => {
              addNotification({
                title: 'Details submitted to lender successfully!',
                severity: 'success'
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
    } else {
      navigate(`/v2/applications/${applicationData?.guid}/submit-to-lender`);
    }
  }, [shouldNotRedirectToLenderFlow, submitToLender, application, addNotification, navigate, applicationData?.guid]);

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
      ...(showSubmitToLenderButton
        ? [
          {
            label: 'Submit To Lender',
            onClick: handleSubmitToLender,
            disabled: isLenderFlowFetching || isSubmittingToLender || !lenderFlow?.flow,
            loading: isLenderFlowFetching || isSubmittingToLender,
            tooltip: lenderFlow?.message,
          },
        ]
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
    [showSubmitToLenderButton, handleSubmitToLender, isLenderFlowFetching, isSubmittingToLender, lenderFlow?.flow, lenderFlow?.message, handleEditApplication, handleOpenMenu]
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
          subtitle={<ApplicationType applicationType={applicationData?.applicationType} isCoPilot={!!applicationData?.applicationUserContext?.isCoPilotReferredBy}/>}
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
