import { FieldWrapper, LayoutGrid, LayoutGridItem, ToggleButtonField } from '@/components';
import { DateFormat, GenderOptions, MartialStatusOptions } from '@/constants';
import { PeopleDetailsSchemaType } from '@/schemas';
import { Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { DateValidationError, DesktopDatePicker } from '@mui/x-date-pickers';
import { sub } from 'date-fns';
import { t } from 'i18next';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export type PeopleDetails = {
  personalDetails: PeopleDetailsSchemaType;
};

export const PeopleDetails = () => {
  const {
    formState: { errors },
    register,
    control,
    setError: setFieldError,
    clearErrors,
  } = useFormContext<{ personalDetails: PeopleDetailsSchemaType }>();

  const handleSetError = useCallback(
    (error: DateValidationError | null) => {
      switch (error) {
        case 'maxDate': {
          setFieldError('personalDetails.dateOfBirth', { message: t('date.over18', { ns: 'fields' }) });
          break;
        }

        case 'invalidDate': {
          setFieldError('personalDetails.dateOfBirth', { message: t('date.invalid', { ns: 'fields' }) });
          break;
        }

        default: {
          clearErrors('personalDetails.dateOfBirth');
        }
      }
    },
    [setFieldError, clearErrors]
  );

  return (
    <Stack spacing={2}>
      <Typography variant="h3">Personal Details</Typography>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <FieldWrapper
          fieldId={'firstname'}
          label={'First Name'}
          error={!!errors.personalDetails?.firstName}
          errorMessage={errors.personalDetails?.firstName?.message}
          renderField={(error) => (
            <TextField id={'firstname'} error={error} {...register('personalDetails.firstName')} />
          )}
        />

        <FieldWrapper
          fieldId={'middleName'}
          label={'Middle Name'}
          error={!!errors.personalDetails?.middleName}
          errorMessage={errors.personalDetails?.middleName?.message}
          renderField={(error) => (
            <TextField id={'middleName'} error={error} {...register('personalDetails.middleName')} />
          )}
        />

        <FieldWrapper
          fieldId={'lastname'}
          label={'Last Name'}
          error={!!errors.personalDetails?.lastName}
          errorMessage={errors.personalDetails?.lastName?.message}
          renderField={(error) => <TextField id={'lastname'} error={error} {...register('personalDetails.lastName')} />}
        />

        <FieldWrapper
          fieldId="dateOfBirth"
          label="Date of Birth"
          error={!!errors.personalDetails?.dateOfBirth}
          errorMessage={errors.personalDetails?.dateOfBirth?.message}
          renderField={() => (
            <Controller
              control={control}
              name="personalDetails.dateOfBirth"
              render={({ field: { value, onChange, ...field } }) => (
                <DesktopDatePicker
                  format={DateFormat.DAY_MONTH_YEAR}
                  value={value ?? null}
                  onChange={(value) => {
                    onChange(value);
                  }}
                  onError={(newError) => handleSetError(newError)}
                  maxDate={sub(new Date(), { years: 18 })}
                  {...field}
                  slotProps={{ textField: { error: !!errors.personalDetails?.dateOfBirth, id: 'dateOfBirth' } }}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'phone'}
          label={'Phone'}
          error={!!errors.personalDetails?.phone}
          errorMessage={errors.personalDetails?.phone?.message}
          renderField={(error) => <TextField id={'phone'} error={error} {...register('personalDetails.phone')} />}
        />

        <FieldWrapper
          fieldId={'otherPhone'}
          label={'Other Phone'}
          error={!!errors.personalDetails?.otherPhone}
          errorMessage={errors.personalDetails?.otherPhone?.message}
          renderField={(error) => (
            <TextField id={'otherPhone'} error={error} {...register('personalDetails.otherPhone')} />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 12, md: 6 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            error={!!errors.personalDetails?.email}
            errorMessage={errors.personalDetails?.email?.message}
            renderField={(error) => <TextField id={'email'} error={error} {...register('personalDetails.email')} />}
          />
        </LayoutGridItem>

        <FieldWrapper
          fieldId={'gender'}
          label={'Gender'}
          error={!!errors.personalDetails?.gender}
          errorMessage={errors.personalDetails?.gender?.message}
          renderField={() => (
            <ToggleButtonField id="gender" name="personalDetails.gender" control={control} clearable>
              {GenderOptions.map((option) => (
                <ToggleButton key={option.value} value={option.value}>
                  {option.label}
                </ToggleButton>
              ))}
            </ToggleButtonField>
          )}
        />

        <FieldWrapper
          fieldId={'maritalStatus'}
          label={'Marital Status'}
          error={!!errors.personalDetails?.maritalStatus}
          errorMessage={errors.personalDetails?.maritalStatus?.message}
          renderField={() => (
            <ToggleButtonField id="maritalStatus" name="personalDetails.maritalStatus" control={control} clearable>
              {MartialStatusOptions.map((option) => (
                <ToggleButton key={option.value} value={option.value}>
                  {option.label}
                </ToggleButton>
              ))}
            </ToggleButtonField>
          )}
        />
      </LayoutGrid>
    </Stack>
  );
};
