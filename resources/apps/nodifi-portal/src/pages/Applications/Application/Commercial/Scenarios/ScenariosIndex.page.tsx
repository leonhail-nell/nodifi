import { paths } from '@/routes/paths';
import Add from '@mui/icons-material/Add';
import {
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  ScenariosTable,
  updateDocumentTitle,
  useCreateScenario,
  useNotifications,
  useRoleTree,
} from '@nodifi/ui';
import { ReactElement, useCallback, useMemo } from 'react';
import { Navigate, useNavigate, useParams } from 'react-router-dom';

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
          navigate(`./${scenario.id}`);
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
        icon: Add,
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
        <PageTitle title={'Scenarios'} actions={pageActions} />
      </PageHeader>

      <PageContent>
        <ScenariosTable />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../credit-papers'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../feasibility'),
        }}
      />
    </PageContainer>
  );
};

export default ScenariosIndex;
