import { zodResolver } from '@hookform/resolvers/zod';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { FormProvider, useForm } from 'react-hook-form';
import { Navigate, useNavigate, useParams } from 'react-router-dom';
import {
  AddBusiness,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../../components';
import { useAddPrimaryBorrower, useExistingBusinesses, useGetPrimaryBorrower } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { CommercialEntitySchemaType, commercialEntityFormSchema } from '../../../schemas';

export const AddPrimaryBorrower = () => {
  const { application } = useParams();
  const { mutate: addPrimaryBorrower, isLoading: addPrimaryBorrowerIsLoading } = useAddPrimaryBorrower();
  const { data: primaryBorrower, isFetching, isSuccess } = useGetPrimaryBorrower(application);
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const existingBusinesses = useExistingBusinesses(application);

  const methods = useForm<CommercialEntitySchemaType>({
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
      selectExisting: false,
    },
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onChange',
  });
  const { handleSubmit } = methods;

  const addNewPrimaryBorrower = (data: CommercialEntitySchemaType) => {
    if (!data.entityType) {
      addNotification({ title: 'No entity type', severity: 'error' });
      return;
    }

    addPrimaryBorrower(
      {
        application,
        data: {
          partKindId: NodifiEnumKindsPart.Applicant,
          kindId: data.entityType,
          ...data,
          selectExisting: false,
        },
      },
      {
        onSuccess: () => {
          addNotification({ title: 'Primary Entity saved successfully', severity: 'success' });
          navigate('../');
        },
        onError: () => addNotification({ title: 'Primary Entity failed to be saved', severity: 'error' }),
      }
    );
  };

  const addExistingBusiness = async (data: CommercialEntitySchemaType) => {
    if (!data.entityType) {
      addNotification({ title: 'No entity type', severity: 'error' });
      return;
    }

    addPrimaryBorrower(
      {
        application,
        data: {
          partKindId: NodifiEnumKindsPart.Applicant,
          kindId: data.entityType,
          businessId: data.id,
          selectExisting: true,
        },
      },
      {
        onSuccess: () => {
          addNotification({ title: 'Primary Entity saved successfully', severity: 'success' });
          navigate('../../entity-structure');
        },
        onError: () => addNotification({ title: 'Primary Entity failed to be saved', severity: 'error' }),
      }
    );
  };

  const handleAdd = () => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          addExistingBusiness(data);
        } else {
          addNewPrimaryBorrower(data);
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  if (isSuccess && primaryBorrower) {
    return <Navigate to={'../../entity-structure'} />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Add Primary Entity'} />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <AddBusiness isTrust={false} existingBusinessOptions={existingBusinesses.data} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleAdd,
          buttonProps: {
            loading: addPrimaryBorrowerIsLoading,
          },
        }}
      />
    </PageContainer>
  );
};
export default AddPrimaryBorrower;
