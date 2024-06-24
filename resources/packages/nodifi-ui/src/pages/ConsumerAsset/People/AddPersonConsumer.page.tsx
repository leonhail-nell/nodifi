import {
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  MaskedField,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  ToggleButtonField,
} from '@/components';
import { useAddPersonConsumer, useOrphanedPeople } from '@/hooks';
import { useNotifications } from '@/providers';
import { AddPersonConsumerFormSchemaType, addPersonConsumerFormSchema } from '@/schemas';
import { NodifiEnumKindsPart } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, ListItem, ListItemText, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from 'i18next';
import { useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const AddPersonConsumer = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { mutate: addPersonConsumer } = useAddPersonConsumer();
  const { addNotification } = useNotifications();
  const { data: orphanedPeople } = useOrphanedPeople(application);

  const {
    register,
    control,
    handleSubmit,
    formState: { errors },
    watch,
  } = useForm<AddPersonConsumerFormSchemaType>({
    resolver: zodResolver(addPersonConsumerFormSchema),
    defaultValues: {
      partKind: NodifiEnumKindsPart.Applicant,
      selectExisting: false,
      existingContact: '',
      personalDetails: {
        firstName: '',
        middleName: '',
        lastName: '',
        phone: '',
        email: '',
      },
    },
    mode: 'onBlur',
  });

  const handleBack = useCallback(() => navigate('../'), [navigate]);

  const handleAddPerson = useCallback(() => {
    if (!application) return;

    handleSubmit(
      (data) =>
        addPersonConsumer(
          {
            application,
            data,
          },
          {
            onSuccess: (data) => navigate(`../${data.id}`),
            onError: () => addNotification({ title: 'Failed to add person', severity: 'error' }),
          }
        ),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [addNotification, addPersonConsumer, application, handleSubmit, navigate]);

  const typeOptions = useMemo(
    () => [
      {
        label: t(NodifiEnumKindsPart.Applicant, { ns: 'kinds' }),
        value: NodifiEnumKindsPart.Applicant,
      },
      {
        label: t(NodifiEnumKindsPart.NonBorrowingSpouse, { ns: 'kinds' }),
        value: NodifiEnumKindsPart.NonBorrowingSpouse,
      },
    ],
    []
  );

  const selectExisting = watch('selectExisting');

  const formatLabelMeta = useCallback((properties: string[]) => properties.filter(Boolean).join(' • '), []);

  const formatOptionLabel = useCallback(
    (name: string, meta: string[]) => (meta.filter(Boolean).length ? `${name} - ${formatLabelMeta(meta)}` : name),
    [formatLabelMeta]
  );

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'People'} onClick={handleBack} />
        <PageTitle title={'Add Person'} />
      </PageHeader>

      <PageContent>
        <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 4 }} columnSpacing={3}>
          <FieldWrapper
            sx={{ marginBottom: 2 }}
            fieldId="type"
            label="Type"
            error={!!errors.partKind}
            errorMessage={errors.partKind?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'partKind'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'type'}
                    onChange={(_, data) => {
                      onChange(data?.value ?? null);
                    }}
                    value={typeOptions.find((o) => o.value === value) ?? null}
                    options={typeOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />

          <LayoutGridItem breakPoints={{ xs: 0, sm: 6, md: 8 }} />

          <FieldWrapper
            fieldId="createNew"
            renderField={() => (
              <ToggleButtonField id={'createNew'} control={control} name={'selectExisting'}>
                <ToggleButton value={false}>Create New</ToggleButton>
                <ToggleButton value={true}>Select Existing</ToggleButton>
              </ToggleButtonField>
            )}
          />

          <LayoutGridItem breakPoints={{ xs: 0, sm: 6, md: 8 }} />
        </LayoutGrid>

        {selectExisting ? (
          <LayoutGrid breakPoints={{ xs: 12 }} columnSpacing={3}>
            <FieldWrapper
              fieldId="existingContact"
              label="Existing Contact"
              error={!!errors.existingContact}
              errorMessage={errors.existingContact?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'existingContact'}
                  shouldUnregister
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'existingContact'}
                      onChange={(_, data) => {
                        onChange(data?.id ?? null);
                      }}
                      getOptionLabel={(option) => formatOptionLabel(option.name, [option.phone, option.email])}
                      value={orphanedPeople?.find((o) => o.id === value) ?? null}
                      options={orphanedPeople ?? []}
                      renderOption={(props, option) => (
                        <ListItem {...props}>
                          <ListItemText
                            primary={option.name}
                            secondary={formatLabelMeta([option.phone, option.email])}
                            secondaryTypographyProps={{
                              variant: 'small',
                            }}
                          />
                        </ListItem>
                      )}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </LayoutGrid>
        ) : (
          <LayoutGrid breakPoints={{ xs: 12, sm: 6, md: 4 }} columnSpacing={3}>
            <LayoutGridItem breakPoints={{ xs: 12 }} marginBottom={1}>
              <Typography variant={'h4'}>Personal Details</Typography>
            </LayoutGridItem>

            <FieldWrapper
              fieldId="firstName"
              label="First Name"
              error={!!errors.personalDetails?.firstName}
              errorMessage={errors.personalDetails?.firstName?.message}
              renderField={(error) => (
                <TextField
                  id="firstName"
                  {...register('personalDetails.firstName')}
                  error={error}
                  inputProps={{ maxLength: 255 }}
                />
              )}
            />

            <FieldWrapper
              fieldId="middleName"
              label="Middle Name"
              error={!!errors.personalDetails?.middleName}
              errorMessage={errors.personalDetails?.middleName?.message}
              renderField={(error) => (
                <TextField
                  id="middleName"
                  {...register('personalDetails.middleName')}
                  error={error}
                  inputProps={{ maxLength: 255 }}
                />
              )}
            />

            <FieldWrapper
              fieldId="lastName"
              label="Last Name"
              error={!!errors.personalDetails?.lastName}
              errorMessage={errors.personalDetails?.lastName?.message}
              renderField={(error) => (
                <TextField
                  id="lastName"
                  {...register('personalDetails.lastName')}
                  error={error}
                  inputProps={{ maxLength: 255 }}
                />
              )}
            />

            <FieldWrapper
              fieldId="phone"
              label="Mobile Number"
              error={!!errors.personalDetails?.phone}
              errorMessage={errors.personalDetails?.phone?.message}
              renderField={(error) => (
                <MaskedField
                  control={control}
                  name={'personalDetails.phone'}
                  format={'##########'}
                  id="phone"
                  error={error}
                />
              )}
            />

            <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 8 }}>
              <FieldWrapper
                fieldId="email"
                label="Email"
                error={!!errors.personalDetails?.email}
                errorMessage={errors.personalDetails?.email?.message}
                renderField={(error) => (
                  <TextField
                    id="email"
                    {...register('personalDetails.email')}
                    error={error}
                    inputProps={{ maxLength: 255 }}
                  />
                )}
              />
            </LayoutGridItem>
          </LayoutGrid>
        )}
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Add Person',
          onClick: handleAddPerson,
        }}
      />
    </PageContainer>
  );
};
