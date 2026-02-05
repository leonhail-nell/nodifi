import { zodResolver } from '@hookform/resolvers/zod';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import {
  CreateIndividualForm,
  createIndividualSchema,
  CreateIndividualSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCreateIndividual,
  useDebounce,
  useGetDuplicateIndividuals,
  useNotifications,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const CreateIndividual = () => {
  const { addNotification } = useNotifications();
  const { mutate, isPending } = useCreateIndividual();
  const navigate = useNavigate();

  const methods = useForm<CreateIndividualSchemaType>({
    resolver: zodResolver(createIndividualSchema),
    defaultValues: {
      duplicatesChecked: false,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    watch,
    formState: { isValid },
  } = methods;

  const individualFieldValues = watch();
  const debouncedIndividualFieldValues = useDebounce(individualFieldValues, 800);
  const duplicatesCheckedValue = watch('duplicatesChecked');

  const { data: duplicateData, isFetching: isFetchingDuplicates } = useGetDuplicateIndividuals({
    firstName: debouncedIndividualFieldValues.firstName,
    lastName: debouncedIndividualFieldValues.lastName,
    phone: debouncedIndividualFieldValues.phone,
    email: debouncedIndividualFieldValues.email,
  });

  const handleCreateIndividual = useCallback(async () => {
    handleSubmit((data) => {
      mutate(data, {
        onSuccess: (data) => {
          addNotification({
            title: 'Individual created successfully.',
            severity: 'success',
          });
          navigate(paths.individuals.individual.home.href(data.id));
        },

        onError: () =>
          addNotification({
            title: 'Failed to create individual.',
            severity: 'error',
          }),
      });
    })();
  }, [handleSubmit, addNotification, mutate, navigate]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Create Individual'} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <CreateIndividualForm duplicates={duplicateData} />
        </FormProvider>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Create Individual',
          onClick: handleCreateIndividual,
          buttonProps: {
            loading: isPending || isFetchingDuplicates,
            disabled: !isValid || (duplicateData && duplicateData.length > 0 && !duplicatesCheckedValue),
          },
        }}
      />
    </PageContainer>
  );
};

export default CreateIndividual;
