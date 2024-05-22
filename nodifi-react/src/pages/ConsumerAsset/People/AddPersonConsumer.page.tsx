import {
  FieldWrapper,
  MaskedField,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useAddPersonConsumer } from '@/hooks';
import { useNotifications } from '@/providers';
import { addPersonConsumerFormSchema, type AddPersonConsumerType } from '@/schemas';
import { NodifiEnumKindsPart } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, TextField } from '@mui/material';
import Grid2 from '@mui/material/Unstable_Grid2/Grid2';
import { t } from 'i18next';
import { useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const AddPersonConsumer = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { mutate: addPersonConsumer } = useAddPersonConsumer();
  const { addNotification } = useNotifications();

  const {
    register,
    control,
    handleSubmit,
    formState: { errors },
  } = useForm<AddPersonConsumerType>({
    resolver: zodResolver(addPersonConsumerFormSchema),
    defaultValues: {
      partKind: NodifiEnumKindsPart.Applicant,
      personalDetails: {
        firstName: '',
        middleName: '',
        lastName: '',
        mobileNumber: '',
        email: '',
      },
    },
    mode: 'onBlur',
  });

  const handleBack = useCallback(() => navigate('../'), [navigate]);

  const handleAddPerson = useCallback(() => {
    if (!application) return;

    handleSubmit((data) =>
      addPersonConsumer(
        {
          application,
          data,
        },
        {
          onSuccess: (data) => navigate(`../${data.id}`),
          onError: () => addNotification({ title: 'Failed to add person', severity: 'error' }),
        }
      )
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

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={'People'} onClick={handleBack} />
        <PageTitle title={'Add Person'} />
      </PageHeader>

      <PageContent>
        <Grid2 container columnSpacing={3} rowSpacing={1}>
          <Grid2 xs={12} sm={6} md={4}>
            <FieldWrapper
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
          </Grid2>

          <Grid2 xs={0} sm={6} md={8} />

          <Grid2 xs={12} sm={6} md={4}>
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
          </Grid2>

          <Grid2 xs={12} sm={6} md={4}>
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
          </Grid2>

          <Grid2 xs={12} sm={6} md={4}>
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
          </Grid2>

          <Grid2 xs={12} sm={6} md={4}>
            <FieldWrapper
              fieldId="mobileNumber"
              label="Mobile Number"
              error={!!errors.personalDetails?.mobileNumber}
              errorMessage={errors.personalDetails?.mobileNumber?.message}
              renderField={(error) => (
                <MaskedField
                  control={control}
                  name={'personalDetails.mobileNumber'}
                  format={'##########'}
                  id="mobileNumber"
                  error={error}
                />
              )}
            />
          </Grid2>

          <Grid2 xs={12} md={8}>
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
          </Grid2>
        </Grid2>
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
