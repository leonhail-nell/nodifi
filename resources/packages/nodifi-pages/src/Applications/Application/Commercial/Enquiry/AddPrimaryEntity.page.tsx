import { zodResolver } from '@hookform/resolvers/zod';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumKindsPart } from '@nodifi/types';
import {
  AddBusiness as AddBusinessBlock,
  AddPrimaryBorrowerFormDefaults,
  CommercialEntitySchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  commercialEntityFormSchema,
  useAddPrimaryBorrower,
  useEditPrimaryEntity,
  useExistingBusinesses,
  useNotifications,
  usePrimaryEntity,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const AddPrimaryEntity = () => {
  const { application, id } = useParams();
  const navigate = useNavigate();
  const isExisting = !!id;
  const { data: primaryEntity } = usePrimaryEntity(application, id, { useErrorBoundary: true });
  const { mutate: addPrimaryEntity, isLoading: addPrimaryEntityIsLoading } = useAddPrimaryBorrower();
  const { mutate: editPrimaryEntity, isLoading: editPrimaryEntityIsLoading } = useEditPrimaryEntity();
  const { addNotification } = useNotifications();
  const existingBusinesses = useExistingBusinesses({ application });

  const methods = useForm<CommercialEntitySchemaType>({
    defaultValues: AddPrimaryBorrowerFormDefaults,
    resolver: zodResolver(commercialEntityFormSchema),
    mode: 'onChange',
    ...(primaryEntity
      ? {
          values: primaryEntity,
        }
      : null),
  });
  const { handleSubmit } = methods;

  const handleSuccess = useCallback(() => {
    navigate(paths.applications.application.commercial.enquiry.href(application));
  }, [navigate, application]);

  const handleError = useCallback(() => {
    addNotification({
      description: 'Failed to add business node',
      severity: 'error',
    });
  }, [addNotification]);

  const editExistingPrimaryEntity = async (data: CommercialEntitySchemaType) => {
    if (!application || !data.entityType) {
      return addNotification({ severity: 'error', description: 'No Application ID or Entity type' });
    }

    editPrimaryEntity(
      {
        application,
        business: id,
        data: {
          kindId: data.entityType,
          ...data,
        },
      },
      {
        onSuccess: handleSuccess,
        onError: handleError,
      }
    );
  };

  const addExistingPrimaryEntity = async (data: CommercialEntitySchemaType) => {
    if (!application || !data.entityType) {
      return addNotification({ severity: 'error', description: 'No Application ID or Entity type' });
    }

    addPrimaryEntity(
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
        onSuccess: handleSuccess,
        onError: handleError,
      }
    );
  };

  const addNewPrimaryEntity = async (data: CommercialEntitySchemaType) => {
    if (!application) {
      return addNotification({ severity: 'error', description: 'No Application ID' });
    }

    if (!data.entityType) {
      addNotification({ title: 'No entity type', severity: 'error' });
      return;
    }

    addPrimaryEntity(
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
        onSuccess: handleSuccess,
        onError: handleError,
      }
    );
  };

  const handleAdd = () => {
    handleSubmit(
      (data) => {
        if (isExisting) {
          return editExistingPrimaryEntity(data);
        }

        if (data.selectExisting) {
          return addExistingPrimaryEntity(data);
        }

        return addNewPrimaryEntity(data);
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <NavigationBack label={'Enquiry'} to={paths.applications.application.commercial.enquiry.href(application)} />

        <PageTitle title={isExisting ? 'Edit Primary Organisation' : 'Add Primary Organisation'} />
      </PageHeader>

      <PageContent paddingX={2}>
        <FormProvider {...methods}>
          <AddBusinessBlock existingBusinessOptions={existingBusinesses.data} hideSelectExisting={isExisting} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleAdd,
          buttonProps: {
            loading: addPrimaryEntityIsLoading || editPrimaryEntityIsLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.applications.application.commercial.enquiry.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default AddPrimaryEntity;
