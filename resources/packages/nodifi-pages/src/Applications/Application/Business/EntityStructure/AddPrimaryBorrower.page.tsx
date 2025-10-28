import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusiness,
  AddPrimaryBorrowerFormDefaults,
  CommercialEntitySchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  commercialEntityFormSchema,
  useAddPrimaryBorrower,
  useExistingBusinesses,
  useGetPrimaryBorrower,
  useNotifications,
} from '@nodifi/ui';
import { FormProvider, useForm } from 'react-hook-form';
import { Navigate, useNavigate, useParams } from 'react-router-dom';

const AddPrimaryBorrower = () => {
  const { application } = useParams();
  const { mutate: addPrimaryBorrower, isPending: addPrimaryBorrowerIsLoading } = useAddPrimaryBorrower();
  const { data: primaryBorrower, isFetching, isSuccess } = useGetPrimaryBorrower(application);
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const existingBusinesses = useExistingBusinesses(application);

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: AddPrimaryBorrowerFormDefaults,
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
          navigate(paths.applications.application.business.entityStructure.href(application));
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
          navigate(paths.applications.application.business.entityStructure.href(application));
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
    return <Navigate to={paths.applications.application.business.entityStructure.href(application)} />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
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
