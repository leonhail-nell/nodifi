import { FieldWrapper, LayoutGrid, LayoutGridItem, ToggleButtonField } from '@/components';
import { DateFormat, GenderOptions, MartialStatusOptions } from '@/constants';
import { Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { DateValidationError, DesktopDatePicker } from '@mui/x-date-pickers';
import { sub } from 'date-fns';
import { t } from 'i18next';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { PeopleDetailsSchemaType } from './PeopleDetails.schema';

export type PeopleDetails = {
  peopleDetails: PeopleDetailsSchemaType;
};

export const PeopleDetails = () => {
  const {
    formState: { errors },
    register,
    control,
    setError: setFieldError,
    clearErrors,
  } = useFormContext<{ peopleDetails: PeopleDetailsSchemaType }>();

  const handleSetError = useCallback(
    (error: DateValidationError | null) => {
      switch (error) {
        case 'maxDate': {
          setFieldError('peopleDetails.dateOfBirth', { message: t('date.over18', { ns: 'fields' }) });
          break;
        }

        case 'invalidDate': {
          setFieldError('peopleDetails.dateOfBirth', { message: t('date.invalid', { ns: 'fields' }) });
          break;
        }

        default: {
          clearErrors('peopleDetails.dateOfBirth');
        }
      }
    },
    [setFieldError, clearErrors]
  );

  return (
    <Stack spacing={2}>
      <Typography variant="h3">People Details</Typography>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <FieldWrapper
          fieldId={'firstname'}
          label={'First Name'}
          error={!!errors.peopleDetails?.firstname}
          errorMessage={errors.peopleDetails?.firstname?.message}
          renderField={(error) => <TextField id={'firstname'} error={error} {...register('peopleDetails.firstname')} />}
        />

        <FieldWrapper
          fieldId={'middleName'}
          label={'Middle Name'}
          error={!!errors.peopleDetails?.middleName}
          errorMessage={errors.peopleDetails?.middleName?.message}
          renderField={(error) => (
            <TextField id={'middleName'} error={error} {...register('peopleDetails.middleName')} />
          )}
        />

        <FieldWrapper
          fieldId={'lastname'}
          label={'Last Name'}
          error={!!errors.peopleDetails?.lastname}
          errorMessage={errors.peopleDetails?.lastname?.message}
          renderField={(error) => <TextField id={'lastname'} error={error} {...register('peopleDetails.lastname')} />}
        />

        <FieldWrapper
          fieldId="dateOfBirth"
          label="Date of Birth"
          error={!!errors.peopleDetails?.dateOfBirth}
          errorMessage={errors.peopleDetails?.dateOfBirth?.message}
          renderField={() => (
            <Controller
              control={control}
              name="peopleDetails.dateOfBirth"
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
                  sx={{ width: '100%' }}
                  slotProps={{ textField: { error: !!errors.peopleDetails?.dateOfBirth, id: 'dateOfBirth' } }}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'phone'}
          label={'Phone'}
          error={!!errors.peopleDetails?.phone}
          errorMessage={errors.peopleDetails?.phone?.message}
          renderField={(error) => <TextField id={'phone'} error={error} {...register('peopleDetails.phone')} />}
        />

        <FieldWrapper
          fieldId={'otherPhone'}
          label={'Other Phone'}
          error={!!errors.peopleDetails?.otherPhone}
          errorMessage={errors.peopleDetails?.otherPhone?.message}
          renderField={(error) => (
            <TextField id={'otherPhone'} error={error} {...register('peopleDetails.otherPhone')} />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 12, md: 6 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            error={!!errors.peopleDetails?.email}
            errorMessage={errors.peopleDetails?.email?.message}
            renderField={(error) => <TextField id={'email'} error={error} {...register('peopleDetails.email')} />}
          />
        </LayoutGridItem>

        <FieldWrapper
          fieldId={'gender'}
          label={'Gender'}
          error={!!errors.peopleDetails?.gender}
          errorMessage={errors.peopleDetails?.gender?.message}
          renderField={() => (
            <ToggleButtonField id="gender" name="peopleDetails.gender" control={control}>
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
          error={!!errors.peopleDetails?.maritalStatus}
          errorMessage={errors.peopleDetails?.maritalStatus?.message}
          renderField={() => (
            <ToggleButtonField id="maritalStatus" name="peopleDetails.maritalStatus" control={control}>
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
