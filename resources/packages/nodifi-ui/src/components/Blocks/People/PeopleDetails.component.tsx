import { Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { sub } from 'date-fns';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { DateFormat, GenderOptions, MartialStatusOptions, YesNoOptions } from '../../../constants';
import { useFeatureAccess } from '../../../hooks';
import { PeopleDetailsSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../../Forms/MaskedPhoneField.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

export const PeopleDetails = () => {
  const { isAccessible } = useFeatureAccess();
  const {
    formState: { errors },
    register,
    control,
    watch,
    setValue,
  } = useFormContext<{ personalDetails: PeopleDetailsSchemaType }>();

  const knownByPreviousNameValue = watch('personalDetails.knownByPreviousName');

  const handleChangeKnownByPreviousName = useCallback(
    (value: boolean) => {
      if (!value) {
        setValue('personalDetails.otherFirstName', '');
        setValue('personalDetails.otherMiddleName', '');
        setValue('personalDetails.otherLastName', '');
      }
    },
    [setValue]
  );

  return (
    <Stack>
      <Typography variant="h3" mb={2}>
        Personal Details
      </Typography>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <FieldWrapper
          fieldId={'firstname'}
          label={'First Name'}
          error={!!errors.personalDetails?.firstName}
          errorMessage={errors.personalDetails?.firstName?.message}
          renderField={(error) => (
            <TextField
              slotProps={{
                htmlInput: {
                  autocomplete: 'off',
                },
              }}
              id={'firstname'}
              error={error}
              {...register('personalDetails.firstName')}
            />
          )}
        />

        <FieldWrapper
          fieldId={'middleName'}
          label={'Middle Name'}
          error={!!errors.personalDetails?.middleName}
          errorMessage={errors.personalDetails?.middleName?.message}
          renderField={(error) => (
            <TextField
              slotProps={{
                htmlInput: {
                  autocomplete: 'off',
                },
              }}
              id={'middleName'}
              error={error}
              {...register('personalDetails.middleName')}
            />
          )}
        />

        <FieldWrapper
          fieldId={'lastname'}
          label={'Last Name'}
          error={!!errors.personalDetails?.lastName}
          errorMessage={errors.personalDetails?.lastName?.message}
          renderField={(error) => (
            <TextField
              slotProps={{
                htmlInput: {
                  autocomplete: 'off',
                },
              }}
              id={'lastname'}
              error={error}
              {...register('personalDetails.lastName')}
            />
          )}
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
                  maxDate={sub(new Date(), { years: 18 })}
                  {...field}
                  slotProps={{
                    textField: {
                      error: !!errors.personalDetails?.dateOfBirth,
                      id: 'dateOfBirth',
                      onBlur: field.onBlur,
                    },
                  }}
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
          renderField={(error, id) => (
            <MaskedPhoneField
              slotProps={{
                htmlInput: {
                  autocomplete: 'off',
                },
              }}
              id={id}
              name={'personalDetails.phone'}
              control={control}
              error={error}
            />
          )}
        />

        <FieldWrapper
          fieldId={'otherPhone'}
          label={'Other Phone'}
          error={!!errors.personalDetails?.otherPhone}
          errorMessage={errors.personalDetails?.otherPhone?.message}
          renderField={(error, id) => (
            <MaskedPhoneField
              slotProps={{
                htmlInput: {
                  autocomplete: 'off',
                },
              }}
              id={id}
              name={'personalDetails.otherPhone'}
              control={control}
              error={error}
            />
          )}
        />

        <LayoutGridItem breakPoints={{ xs: 12, md: 6 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            error={!!errors.personalDetails?.email}
            errorMessage={errors.personalDetails?.email?.message}
            renderField={(error) => (
              <TextField
                slotProps={{
                  htmlInput: {
                    autocomplete: 'off',
                    inputMode: 'email',
                  },
                }}
                id={'email'}
                error={error}
                {...register('personalDetails.email')}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12, sm: 6, xl: 3 }}>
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
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12, sm: 6, xl: 3 }}>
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
        </LayoutGridItem>

        {isAccessible('commercialSoleTrader') && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6, xl: 3 }}>
            <FieldWrapper
              fieldId={'isSoleTrader'}
              label={'Sole Trader'}
              error={!!errors.personalDetails?.isSoleTrader}
              errorMessage={errors.personalDetails?.isSoleTrader?.message}
              renderField={() => (
                <ToggleButtonField name="personalDetails.isSoleTrader" control={control}>
                  {YesNoOptions.map((option) => (
                    <ToggleButton key={option.label} value={option.value}>
                      {option.label}
                    </ToggleButton>
                  ))}
                </ToggleButtonField>
              )}
            />
          </LayoutGridItem>
        )}

        <LayoutGridItem breakPoints={{ xs: 12, sm: 6, xl: 3 }}>
          <FieldWrapper
            fieldId={'knownByPreviousName'}
            label={'Known by previous name?'}
            error={!!errors.personalDetails?.knownByPreviousName}
            errorMessage={errors.personalDetails?.knownByPreviousName?.message}
            renderField={() => (
              <ToggleButtonField
                name="personalDetails.knownByPreviousName"
                control={control}
                onChange={(_e, value) => handleChangeKnownByPreviousName(value)}
              >
                {YesNoOptions.map((option) => (
                  <ToggleButton key={option.label} value={option.value}>
                    {option.label}
                  </ToggleButton>
                ))}
              </ToggleButtonField>
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>

      {knownByPreviousNameValue && (
        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
          <FieldWrapper
            fieldId={'otherFirstName'}
            label={'Previous First Name'}
            error={!!errors.personalDetails?.otherFirstName}
            errorMessage={errors.personalDetails?.otherFirstName?.message}
            renderField={(error) => (
              <TextField
                slotProps={{
                  htmlInput: {
                    autocomplete: 'off',
                  },
                }}
                id={'otherFirstName'}
                error={error}
                {...register('personalDetails.otherFirstName')}
              />
            )}
          />

          <FieldWrapper
            fieldId={'otherMiddleName'}
            label={'Previous Middle Name'}
            error={!!errors.personalDetails?.otherMiddleName}
            errorMessage={errors.personalDetails?.otherMiddleName?.message}
            renderField={(error) => (
              <TextField
                slotProps={{
                  htmlInput: {
                    autocomplete: 'off',
                  },
                }}
                id={'otherMiddleName'}
                error={error}
                {...register('personalDetails.otherMiddleName')}
              />
            )}
          />

          <FieldWrapper
            fieldId={'otherLastName'}
            label={'Previous Last Name'}
            error={!!errors.personalDetails?.otherLastName}
            errorMessage={errors.personalDetails?.otherLastName?.message}
            renderField={(error) => (
              <TextField
                slotProps={{
                  htmlInput: {
                    autocomplete: 'off',
                  },
                }}
                id={'otherLastName'}
                error={error}
                {...register('personalDetails.otherLastName')}
              />
            )}
          />
        </LayoutGrid>
      )}
    </Stack>
  );
};
