import Add from '@mui/icons-material/Add';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleActionButtons,
  ScenariosTable,
  useCreateScenario,
  useNotifications,
  useRoleTree,
} from '@nodifi/ui';
import { updateDocumentTitle } from '@nodifi/utils';
import { ReactElement, useCallback, useMemo } from 'react';
import { Navigate, useNavigate, useParams } from 'react-router';

const ScenariosIndex = (): ReactElement => {
  const { application } = useParams();
  const { mutate: createScenario } = useCreateScenario();
  const notification = useNotifications();
  const navigate = useNavigate();
  const { data, isFetching } = useRoleTree(application);

  updateDocumentTitle('Credit Paper - Scenarios');

  const handleCreateScenario = useCallback(() => {
    createScenario(
      { application },
      {
        onSuccess: (scenario) => {
          navigate(paths.applications.application.commercial.scenarios.scenario.href(application, scenario.id));
        },
        onError: () =>
          notification.addNotification({
            title: 'Failed to create scenario',
            severity: 'error',
          }),
      }
    );
  }, [application, createScenario, navigate, notification]);

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Scenario',
        startIcon: Add,
        onClick: handleCreateScenario,
      },
    ];
  }, [handleCreateScenario]);

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (data?.structures.length === 0) {
    return <Navigate to={paths.applications.application.commercial.scenarios.noPrimaryEntity.href(application)} />;
  }

  return (
    <PageContainer size="xl" disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Scenarios'} endAdornment={<PageTitleActionButtons actions={pageActions} />} />
      </PageHeader>

      <PageContent>
        <ScenariosTable />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(paths.applications.application.commercial.creditPapers.href(application)),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate(paths.applications.application.commercial.feasibility.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default ScenariosIndex;
