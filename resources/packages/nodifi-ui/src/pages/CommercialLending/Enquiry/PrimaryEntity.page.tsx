import {
  CommercialEntityForm,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '@/components';
import { useAddPrimaryEntity, useEditPrimaryEntity, usePrimaryEntity } from '@/hooks';
import { useNotifications } from '@/providers';
import { CommercialEntitySchemaType, commercialEntityFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const PrimaryEntity = () => {
  const { application, id } = useParams();
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const { data: primaryEntity, isLoading } = usePrimaryEntity(application, id, { useErrorBoundary: true });
  const { mutate: addPrimaryEntity, isLoading: addPrimaryEntityIsLoading } = useAddPrimaryEntity();
  const { mutate: editPrimaryEntity, isLoading: editPrimaryEntityIsLoading } = useEditPrimaryEntity();
  const isExisting = !!id;
  const handleBack = useCallback(
    () => navigate(isExisting ? '../../../../enquiry' : '../../../enquiry', { relative: 'path' }),
    [navigate, isExisting]
  );

  const methods = useForm<CommercialEntitySchemaType, CommercialEntitySchemaType>({
    resolver: zodResolver(commercialEntityFormSchema),
    defaultValues: {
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
      purpose: '',
      selectExisting: false,
    },
    ...(primaryEntity
      ? {
          values: primaryEntity,
        }
      : null),
    mode: 'onSubmit',
  });

  const handleSave = useCallback(() => {
    if (!application) {
      return addNotification({
        title: 'Application Id not found',
        severity: 'error',
      });
    }

    methods.handleSubmit((data: CommercialEntitySchemaType) => {
      if (isExisting) {
        editPrimaryEntity({ application, business: id, data });
      } else {
        addPrimaryEntity({ application, ...data });
      }
      handleBack();
    })();
  }, [application, methods, addNotification, isExisting, handleBack, editPrimaryEntity, id, addPrimaryEntity]);

  if (isExisting && isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Enquiry'} onClick={handleBack} />
        <PageTitle title={`${isExisting ? 'Edit' : 'Add'} Primary Entity`} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <CommercialEntityForm />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: isExisting ? editPrimaryEntityIsLoading : addPrimaryEntityIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: handleBack,
        }}
      />
    </PageContainer>
  );
};
