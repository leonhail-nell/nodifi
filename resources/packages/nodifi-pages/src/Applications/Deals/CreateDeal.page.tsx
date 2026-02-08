import { applications } from '@nodifi/paths/shared/applications.paths';
import {
  CreateDealForm,
  CreateDealSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCreateDeal,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useNavigate } from 'react-router';

const CreateDeal = () => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: createDeal, isPending } = useCreateDeal();

  const handleSubmit = useCallback(
    (data: CreateDealSchemaType) => {
      createDeal(data, {
        onSuccess: (response: App.Crm.Deals.Data.Responses.CreateDealData) => {
          addNotification({
            title: 'Deal created successfully',
            severity: 'success',
          });
          // Navigate to the new application page
          navigate(applications.applications.application.href(response.guid));
        },
        onError: (error: Error) => {
          addNotification({
            title: 'Failed to create deal',
            description: error.message ?? 'An unexpected error occurred',
            severity: 'error',
          });
        },
      });
    },
    [createDeal, addNotification, navigate]
  );

  const handlePrimaryAction = useCallback(() => {
    // Trigger form submission via window method set up by CreateDealForm
    const submitFn = (window as unknown as { __createDealSubmit?: () => void }).__createDealSubmit;
    if (submitFn) {
      submitFn();
    }
  }, []);

  return (
    <PageContainer size="md">
      <PageHeader>
        <PageTitle startAdornment={<NavigationBack title="Deals" to="../" />} title="Create Deal" />
      </PageHeader>
      <PageContent>
        <CreateDealForm onSubmit={handleSubmit} isSubmitting={isPending} />
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Create Deal',
          onClick: handlePrimaryAction,
          buttonProps: {
            loading: isPending,
          },
        }}
      />
    </PageContainer>
  );
};

export default CreateDeal;
