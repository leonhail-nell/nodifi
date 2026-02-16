import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, Typography } from '@mui/material';
import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import {
  CreateOrganisationForm,
  createOrganizationSchema,
  CreateOrganizationSchemaType,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useCreateOrganisation,
  useDebounce,
  useGetDuplicateOrganisations,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

const CreateOrganisation = () => {
  const { addNotification } = useNotifications();
  const { mutate: createOrganisation, isPending: isCreatingOrganisation } = useCreateOrganisation();
  const navigate = useNavigate();

  const methods = useForm<CreateOrganizationSchemaType>({
    resolver: zodResolver(createOrganizationSchema),
    defaultValues: {
      duplicatesChecked: false,
      trustType: null,
    },
    mode: 'onBlur',
  });
  const { handleSubmit, control } = methods;

  const [abn, acn, legalName, businessName, duplicatesChecked] = useWatch({
    control,
    name: ['abn', 'acn', 'legalName', 'businessName', 'duplicatesChecked'],
  });

  const debouncedValues = useDebounce({ abn, acn, legalName, businessName }, 800);
  const { data: duplicateData, isFetching: isFetchingDuplicates } = useGetDuplicateOrganisations(debouncedValues);

  const isDuplicateAbnOrAcn = useMemo(
    () =>
      !!duplicateData &&
      duplicateData.some(
        (duplicate) => (duplicate.abn && duplicate.abn === abn) || (duplicate.acn && duplicate.acn === abn)
      ),
    [duplicateData, abn]
  );

  const isCreateButtonDisabled = useMemo(
    () => isDuplicateAbnOrAcn || (duplicateData && duplicateData.length > 0 && !duplicatesChecked),
    [duplicateData, isDuplicateAbnOrAcn, duplicatesChecked]
  );

  const handleCreate = useCallback(async () => {
    handleSubmit(
      (data) => {
        createOrganisation(data, {
          onSuccess: (data) => {
            addNotification({
              title: 'Organisation created successfully.',
              severity: 'success',
            });
            navigate(paths.organisations.organisation.home.href(data.id));
          },
          onError: () =>
            addNotification({
              title: 'Failed to create organisation.',
              severity: 'error',
            }),
        });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, addNotification, createOrganisation, navigate]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <PageTitle title={'Create Organisation'} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <CreateOrganisationForm duplicates={duplicateData} isDuplicateAbnOrAcn={isDuplicateAbnOrAcn} />
        </FormProvider>
        {isDuplicateAbnOrAcn && (
          <Alert severity="warning">
            <Typography variant="body2">Organisations with the same ABN or ACN are not allowed.</Typography>
          </Alert>
        )}
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Create Organisation',
          onClick: handleCreate,
          buttonProps: {
            loading: isCreatingOrganisation || isFetchingDuplicates,
            disabled: isCreateButtonDisabled,
          },
        }}
      />
    </PageContainer>
  );
};

export default CreateOrganisation;
