import {
  CommercialEntityForm,
  CommercialEntitySchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  commercialEntityFormSchema,
} from '@/components';
import { useAddPrimaryBorrower, useEditPrimaryBorrower, usePrimaryBorrower } from '@/hooks';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const PrimaryBorrower = () => {
  const { application, id } = useParams();
  const navigate = useNavigate();

  const { data: primaryBorrower } = usePrimaryBorrower(application, id);
  const addPrimaryBorrower = useAddPrimaryBorrower(application);
  const editPrimaryBorrower = useEditPrimaryBorrower();
  const isExisting = !!id;
  const handleBack = useCallback(
    () => navigate(isExisting ? '../../../../enquiry' : '../../../enquiry', { relative: 'path' }),
    [navigate, isExisting]
  );

  const methods = useForm<CommercialEntitySchemaType, CommercialEntitySchemaType>({
    resolver: zodResolver(commercialEntityFormSchema),
    defaultValues: {
      id: '',
      entityType: null,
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
    ...(primaryBorrower
      ? {
          values: primaryBorrower,
        }
      : null),
    mode: 'onChange',
  });

  const handleSave = useCallback(() => {
    methods.handleSubmit((data: CommercialEntitySchemaType) => {
      if (isExisting) {
        editPrimaryBorrower.mutate({ application, business: id, data });
      } else {
        addPrimaryBorrower.mutate(data);
      }
      handleBack();
    })();
  }, [addPrimaryBorrower, editPrimaryBorrower, methods, handleBack, isExisting, application, id]);

  return (
    <PageContainer size="lg" disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'Enquiry'} onClick={handleBack} />
        <PageTitle title={`${isExisting ? 'Edit' : 'Add'} Primary Borrower`} />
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
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: handleBack,
        }}
      />
    </PageContainer>
  );
};
