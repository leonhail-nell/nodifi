import ArrowDropDown from '@mui/icons-material/ArrowDropDown';
import { Stack } from '@mui/material';
import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import { ComponentProps, MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { LendersWithoutFlow, Modal } from '../../constants';
import {
  useApplication,
  useBusinessOrCommercialLayoutRoute,
  useCurrentUser,
  useFeatureAccess,
  useGetLenderFlow,
  useModal,
  useRoleTree,
  useSubmitApiStatus,
  useSubmitCoPilotApplication,
  useSubmitToLender,
} from '../../hooks';
import { useNotifications } from '../../providers';
import { PageTitle } from '../common/Page/PageTitle.component';
import { ApplicationHeaderMenu } from './ApplicationHeaderMenu.component';
import { ApplicationStatusStage } from './ApplicationStatusStage.component';
import { ApplicationType } from './ApplicationType.component';

export interface ApplicationHeaderProps extends ComponentProps<typeof Stack> {
  application?: string;
}

export const ApplicationHeader = ({ application, ...rest }: ApplicationHeaderProps): ReactElement => {
  const { data: user } = useCurrentUser();
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);
  const { data: applicationData } = useApplication(application);
  const { isRoute } = useBusinessOrCommercialLayoutRoute();
  const { data: roleTreeData } = useRoleTree(isRoute ? application : undefined);
  const { isLoading: isSubmittingCoPilot } = useSubmitCoPilotApplication();
  const { mutate: submitToLender, isLoading: isSubmittingToLender } = useSubmitToLender();
  const { data: lenderFlow, isFetching: isLenderFlowFetching } = useGetLenderFlow(
    application,
    !applicationData?.applicationUserContext?.isCoPilotReferredBy
  );
  const {
    isFetching: isSubmitApiStatusFetching,
    error: submitApiStatusError,
    isError: isSubmitApiStatusError,
  } = useSubmitApiStatus(
    application,
    user?.user.features.newSubmitViaApi && !applicationData?.applicationUserContext?.isCoPilotReferredBy
  );

  const { isAccessible, currentUser } = useFeatureAccess();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();

  const [openSubmitCoPilotDialog] = useModal(Modal.SubmitCoPilotDialog);
  const [openChangeApplicationStatus] = useModal(Modal.ChangeApplicationStatusDialog);
  const [openChangeApplicationOwner] = useModal(Modal.ChangeApplicationOwnerDialog);
  const [openDirectIntegrationDrawer] = useModal(Modal.DirectIntegrationsDrawer);

  const handleOpenMenu = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  }, []);

  const showFactFindToggle = useMemo(() => applicationData?.showFactFind ?? false, [applicationData]);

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

  const showSubmitViaApiButton = useMemo(() => {
    return (
      isAccessible('canSelectIntegrations') &&
      applicationData?.applicationFormType !== EnumsApplicationsApplicationFormType.Commercial &&
      !applicationData?.applicationUserContext?.isCoPilotReferredBy &&
      isAccessible('newSubmitViaApi') &&
      !isAccessible('directIntegrations')
    );
  }, [
    applicationData?.applicationFormType,
    applicationData?.applicationUserContext?.isCoPilotReferredBy,
    isAccessible,
  ]);

  const showDirectIntegrationsButton = useMemo(() => isAccessible('directIntegrations'), [isAccessible]);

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

  const handleSubmitViaApi = useCallback(async () => {
    navigate(`/v2/applications/${applicationData?.guid}/submission-acknowledgements`);
  }, [navigate, applicationData?.guid]);

  const handleDirectSubmit = useCallback(async () => {
    if (applicationData?.isDirectSubmissionSupported) {
      navigate(`/v2/applications/${applicationData?.guid}/direct-integrations/validation`);
    } else {
      openDirectIntegrationDrawer();
    }
  }, [openDirectIntegrationDrawer, applicationData?.isDirectSubmissionSupported, applicationData?.guid, navigate]);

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

  const handleEditOwner = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      if (
        !!applicationData?.applicationUserContext?.isEditApplicationDisabled ||
        !applicationData?.applicationUserContext?.canUpdateApplicationOwner
      ) {
        return;
      }

      openChangeApplicationOwner();
      handleClose(e);
    },
    [
      applicationData?.applicationUserContext?.canUpdateApplicationOwner,
      applicationData?.applicationUserContext?.isEditApplicationDisabled,
      handleClose,
      openChangeApplicationOwner,
    ]
  );

  const applicationActionsMap = useMemo(
    () => [
      ...(showDirectIntegrationsButton
        ? [
            {
              label: 'Submit via API',
              onClick: handleDirectSubmit,
            },
          ]
        : []),
      ...(showSubmitViaApiButton
        ? [
            {
              label: 'Submit via API',
              onClick: handleSubmitViaApi,
              disabled: isSubmitApiStatusFetching || isSubmitApiStatusError,
              loading: isSubmitApiStatusFetching,
              tooltip: submitApiStatusError?.response?.data?.message,
            },
          ]
        : []),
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
        label: 'Actions',
        endIcon: ArrowDropDown,
        onClick: handleOpenMenu,
      },
    ],
    [
      showSubmitToLenderButton,
      showDirectIntegrationsButton,
      handleSubmitToLender,
      handleSubmitViaApi,
      isLenderFlowFetching,
      isSubmittingToLender,
      lenderFlow?.flow,
      lenderFlow?.message,
      showCoPilotButton,
      openSubmitCoPilotDialog,
      coPilotDisabled,
      isSubmittingCoPilot,
      isSubmitApiStatusFetching,
      showSubmitViaApiButton,
      applicationData?.applicationUserContext?.isEditApplicationDisabled,
      handleEditApplication,
      handleOpenMenu,
      handleDirectSubmit,
      isSubmitApiStatusError,
      submitApiStatusError?.response?.data?.message,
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
            applicationData && (
              <ApplicationStatusStage
                application={applicationData}
                onClick={handleEditStatus}
                onClickOwner={handleEditOwner}
                showFactFindToggle={showFactFindToggle}
              />
            )
          }
        />
        <ApplicationHeaderMenu anchor={anchorEl} handleClose={handleClose} />
      </Stack>
    </Stack>
  );
};
