import Add from '@mui/icons-material/Add';
import { ReactElement, useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { PageActions, PageContainer, PageContent, PageHeader, PageTitle, ScenariosTable } from '../../../components';
import { useCreateScenario } from '../../../hooks';
import { useNotifications } from '../../../providers';

export const ScenariosIndex = (): ReactElement => {
  const { application } = useParams();
  const { mutate: createScenario } = useCreateScenario();
  const notification = useNotifications();
  const navigate = useNavigate();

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

  return (
    <PageContainer size="lg" disableGutters={false}>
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
