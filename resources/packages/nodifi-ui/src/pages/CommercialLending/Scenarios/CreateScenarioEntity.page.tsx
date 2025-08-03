import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AccordionSelector,
  AccordionSelectorItem,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../../components';
import { useAvailableBusinesses, useCreateScenarioEntity } from '../../../hooks';
import { useNotifications } from '../../../providers';

export const CreateScenarioEntity = () => {
  const { application, scenario } = useParams();
  const {
    data: businesses,
    isLoading: isLoadingBusinesses,
    isSuccess: isSuccessBusinesses,
  } = useAvailableBusinesses(application, scenario, {
    useErrorBoundary: true,
  });
  const { mutate: createScenarioEntity, isLoading: isCreatingScenarioEntity } = useCreateScenarioEntity();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const handleOnClick = useCallback(
    (item: AccordionSelectorItem<unknown>) => {
      createScenarioEntity(
        {
          application,
          scenario,
          businessId: item.id,
        },
        {
          onSuccess: (scenarioEntity) => navigate(`../${scenarioEntity.id}/facilities`),
          onError: () => {
            addNotification({
              title: 'Failed to create scenario business entity.',
              severity: 'error',
            });
          },
        }
      );
    },
    [addNotification, application, createScenarioEntity, navigate, scenario]
  );

  if (isLoadingBusinesses || !isSuccessBusinesses || isCreatingScenarioEntity) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size="xs" disableGutters={false}>
      <PageHeader>
        <NavigationBack to=".." label="Back" />

        <PageTitle title="Add Borrowing Entity" />
      </PageHeader>

      <PageContent pb={0}>
        <AccordionSelector
          items={businesses?.map((b) => ({
            id: b.id,
            label: b.name,
            value: b,
          }))}
          onClick={handleOnClick}
          noChildren
        />
      </PageContent>
    </PageContainer>
  );
};
export default CreateScenarioEntity;
