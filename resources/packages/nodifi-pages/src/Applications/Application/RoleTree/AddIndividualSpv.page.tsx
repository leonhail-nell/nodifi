import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  AddPerson as AddPersonBlock,
  AddPersonSchemaType,
  EntityStructureAddIndividualSpvFormDefaults,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  addPersonSchema,
  useAddIndividualSpv,
  useApplicationType,
  useExistingPeople,
  useFeatureAccess,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const AddIndividualSpv = () => {
  const { application } = useValidatedParams(['application']);
  const { isCommercial } = useApplicationType();
  const navigate = useNavigate();
  const { mutate, isPending } = useAddIndividualSpv();
  const { addNotification } = useNotifications();
  const { data: existingPeople } = useExistingPeople({ application, excludeRootPeople: true });
  const { isAccessible } = useFeatureAccess();

  const methods = useForm<AddPersonSchemaType>({
    resolver: zodResolver(addPersonSchema),
    defaultValues: EntityStructureAddIndividualSpvFormDefaults,
  });
  const { handleSubmit } = methods;

  const showSoleTrader = useMemo(
    () => isCommercial && isAccessible('commercialSoleTrader'),
    [isAccessible, isCommercial]
  );

  const handleError = useCallback(() => {
    addNotification({
      description: 'Failed to add individual entity',
      severity: 'error',
    });
  }, [addNotification]);

  const addExistingPerson = useCallback(
    (data: AddPersonSchemaType) => {
      mutate(
        {
          application,
          data: {
            personId: data.personId,
            selectExisting: true,
            personalDetails: {
              isSoleTrader: data.personalDetails.isSoleTrader,
            },
          },
        },
        {
          onSuccess: (data) =>
            navigate(
              isCommercial
                ? paths.applications.application.commercial.discovery.roleTree.structure.href(application, data.id)
                : paths.applications.application.business.entityStructure.roleTree.structure.href(application, data.id)
            ),
          onError: handleError,
        }
      );
    },
    [mutate, application, handleError, navigate, isCommercial]
  );

  const addNewPerson = useCallback(
    (data: AddPersonSchemaType) => {
      mutate(
        {
          application,
          data: {
            ...data,
            selectExisting: false,
          },
        },
        {
          onSuccess: (data) =>
            navigate(
              isCommercial
                ? paths.applications.application.commercial.discovery.roleTree.structure.href(application, data.id)
                : paths.applications.application.business.entityStructure.roleTree.structure.href(application, data.id)
            ),
          onError: handleError,
        }
      );
    },
    [mutate, application, handleError, navigate, isCommercial]
  );

  const handleAdd = async () => {
    handleSubmit(
      (data) => {
        if (data.selectExisting) {
          addExistingPerson(data);
        } else {
          addNewPerson(data);
        }
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  };

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={3}>
        <NavigationBack
          label={'Add Entity'}
          to={
            isCommercial
              ? paths.applications.application.commercial.discovery.spvCreate.href(application)
              : paths.applications.application.business.entityStructure.create.href(application)
          }
        />

        <PageTitle title={'Add Entity'} />
      </PageHeader>

      <PageContent paddingX={3}>
        <FormProvider {...methods}>
          <Stack spacing={3}>
            <AddPersonBlock existingPeople={existingPeople} isSpv showSoleTrader={showSoleTrader} />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add',
          onClick: handleAdd,
          buttonProps: {
            loading: isPending,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(
              isCommercial
                ? paths.applications.application.commercial.discovery.href(application)
                : paths.applications.application.business.entityStructure.href(application)
            ),
        }}
      />
    </PageContainer>
  );
};

export default AddIndividualSpv;
