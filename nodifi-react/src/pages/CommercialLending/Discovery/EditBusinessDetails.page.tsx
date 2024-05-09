import {
  CommercialEntityForm,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '@/components';
import { useBusiness, useNode, useUpdateBusiness } from '@/hooks';
import { useNotifications } from '@/providers';
import { CommercialEntitySchemaType, commercialEntityFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EditBusinessDetails = () => {
  const navigate = useNavigate();
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId);
  const notifications = useNotifications();
  const updateBusiness = useUpdateBusiness();
  const business = useBusiness(application, node.data?.entity.id);
  const methods = useForm<CommercialEntitySchemaType>({
    resolver: zodResolver(commercialEntityFormSchema),
    defaultValues: {
      selectExisting: false,
      id: '',
      entityType: undefined,
      abn: '',
      acn: '',
      legalEntityName: '',
      businessName: '',
      industry: null,
      address: {
        placeId: undefined,
        streetNumber: '',
        streetName: '',
        streetType: '',
        suburb: '',
        state: '',
        postcode: '',
        fullAddress: undefined,
      },
      website: '',
      abnRegistrationDate: null,
      gstRegistrationDate: null,
      businessNotes: '',
    },
    mode: 'onChange',
    ...(business.isSuccess ? { values: business.data } : {}),
  });
  const { handleSubmit } = methods;

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateBusiness.mutate(
          {
            application,
            business: node.data?.entity.id,
            data,
          },
          {
            onSuccess: () => navigate('../..'),
            onError: () => {
              notifications.addNotification({
                title: 'Business failed to update',
                severity: 'error',
              });
            },
          }
        );
      },
      // TODO: Remove after integration
      (errors) => console.log('Update business errors: ', errors)
    )();
  }, [application, updateBusiness, handleSubmit, navigate, node, notifications]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Edit Business Details" />
      </PageHeader>

      <PageContent>
        <PageLoader isLoading={!!business.isFetching} />

        <FormProvider {...methods}>
          <CommercialEntityForm />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
      />
    </PageContainer>
  );
};
