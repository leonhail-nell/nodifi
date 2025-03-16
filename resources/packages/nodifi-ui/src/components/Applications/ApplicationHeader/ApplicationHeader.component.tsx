import { ApplicationHeaderMenu, ApplicationStatusStage, ApplicationType, PageTitle } from '@/components';
import { BugFeedbackDialog } from '@/components/common/BugFeedbackDialog/BugFeedbackDialog.component';
import { Modal } from '@/constants';
import { LendersWithoutFlow } from '@/constants/lenders';
import {
  useApplication,
  useFeatureAccess,
  useGetLenderFlow,
  useModal,
  useRoleTree,
  useSubmitCoPilotApplication,
  useSubmitToLender,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { EnumsApplicationsApplicationFormType } from '@/types/enums';
import ArrowDropDown from '@mui/icons-material/ArrowDropDown';
import { Alert, Stack } from '@mui/material';
import { ComponentProps, MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export interface ApplicationHeaderProps extends ComponentProps<typeof Stack> {
  application?: string;
}

export const ApplicationHeader = ({ application, ...rest }: ApplicationHeaderProps): ReactElement => {
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);
  const { data: applicationData } = useApplication(application);
  const { data: roleTreeData } = useRoleTree(application);
  const { isLoading: isSubmittingCoPilot } = useSubmitCoPilotApplication();
  const { mutate: submitToLender, isLoading: isSubmittingToLender } = useSubmitToLender();
  const { data: lenderFlow, isFetching: isLenderFlowFetching } = useGetLenderFlow(
    application,
    !applicationData?.applicationUserContext?.isCoPilotReferredBy
  );
  const { isAccessible, currentUser } = useFeatureAccess();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();

  const [openSubmitCoPilotDialog] = useModal(Modal.SubmitCoPilotDialog);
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
    return (
      isAccessible('canSelectIntegrations') &&
      applicationData?.applicationFormType !== EnumsApplicationsApplicationFormType.Commercial &&
      !applicationData?.applicationUserContext?.isCoPilotReferredBy
    );
  }, [
    applicationData?.applicationFormType,
    applicationData?.applicationUserContext?.isCoPilotReferredBy,
    isAccessible,
  ]);

  const showCoPilotButton = useMemo(() => {
    return (
      applicationData?.applicationFormType !== EnumsApplicationsApplicationFormType.Commercial &&
      applicationData?.applicationUserContext?.isCoPilotReferredBy
    );
  }, [applicationData?.applicationFormType, applicationData?.applicationUserContext?.isCoPilotReferredBy]);

  const coPilotDisabled = useMemo(() => {
    return (
      isSubmittingCoPilot ||
      !currentUser?.user?.defaultGroup?.canSubmitCoPilot ||
      applicationData?.applicationUserContext?.isEditApplicationDisabled
    );
  }, [
    applicationData?.applicationUserContext?.isEditApplicationDisabled,
    currentUser?.user?.defaultGroup?.canSubmitCoPilot,
    isSubmittingCoPilot,
  ]);

  const shouldNotRedirectToLenderFlow = useMemo(() => {
    return LendersWithoutFlow.includes(applicationData?.loan?.lender?.slug ?? '');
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
    } else {
      navigate(`/v2/applications/${applicationData?.guid}/submit-to-lender`);
    }
  }, [shouldNotRedirectToLenderFlow, submitToLender, application, addNotification, navigate, applicationData?.guid]);

  const handleEditApplication = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      if (!!applicationData?.applicationUserContext?.isEditApplicationDisabled) {
        return;
      }

      navigate(`/v2/applications/${application}/${applicationData?.applicationFormType}`);
      handleClose(e);
    },
    [
      applicationData?.applicationUserContext?.isEditApplicationDisabled,
      applicationData?.applicationFormType,
      navigate,
      application,
      handleClose,
    ]
  );

  const handleEditStatus = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      if (!!applicationData?.applicationUserContext?.isEditApplicationDisabled) {
        return;
      }

      openChangeApplicationStatus();
      handleClose(e);
    },
    [applicationData?.applicationUserContext?.isEditApplicationDisabled, handleClose, openChangeApplicationStatus]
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
      ...(showCoPilotButton
        ? [
            {
              label: 'Submit Co-Pilot',
              onClick: openSubmitCoPilotDialog,
              disabled: coPilotDisabled,
              loading: isSubmittingCoPilot,
              tooltip: coPilotDisabled ? 'You do not have permission to submit a Co-Pilot' : undefined,
            },
          ]
        : []),
      {
        label: 'Edit Application',
        disabled: applicationData?.applicationUserContext?.isEditApplicationDisabled,
        onClick: handleEditApplication,
      },
      {
        label: 'More',
        endIcon: ArrowDropDown,
        onClick: handleOpenMenu,
      },
    ],
    [
      showSubmitToLenderButton,
      handleSubmitToLender,
      isLenderFlowFetching,
      isSubmittingToLender,
      lenderFlow?.flow,
      lenderFlow?.message,
      showCoPilotButton,
      openSubmitCoPilotDialog,
      coPilotDisabled,
      isSubmittingCoPilot,
      applicationData?.applicationUserContext?.isEditApplicationDisabled,
      handleEditApplication,
      handleOpenMenu,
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
          subtitle={
            <ApplicationType
              applicationType={applicationData?.applicationType}
              isCoPilot={!!applicationData?.isCoPilot}
            />
          }
          actions={applicationActionsMap}
          subaction={
            applicationData && <ApplicationStatusStage application={applicationData} onClick={handleEditStatus} />
          }
        />
        <ApplicationHeaderMenu anchor={anchorEl} handleClose={handleClose} />
      </Stack>
      {!!applicationData?.applicationUserContext?.isEditApplicationDisabled && (
        <Alert severity={'info'} sx={{ mt: 2 }}>
          This application is locked and can not been edited at this time.
        </Alert>
      )}

      <BugFeedbackDialog />
    </Stack>
  );
};
