import {
  AddressField,
  EquifaxReportRequestDetailsSchemaType,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  LayoutGridProps,
  ToggleButtonField,
} from '@/components';
import { DateFormat, GenderOptions } from '@/constants';
import { EquifaxReportMethodEnum } from '@/types';
import { Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { sub } from 'date-fns';
import { Controller, useFormContext } from 'react-hook-form';

export type EquifaxReportRequestDetails = {
  reportRequestDetails: EquifaxReportRequestDetailsSchemaType;
};

export interface EquifaxReportRequestDetailsProps {
  isScoreseeker?: boolean;
  breakPoints?: LayoutGridProps;
}

export const EquifaxReportRequestDetails = ({
  isScoreseeker = false,
  breakPoints = { xs: 12, sm: 6, md: 3 },
}: EquifaxReportRequestDetailsProps) => {
  const {
    formState: { errors },
    register,
    control,
    watch,
  } = useFormContext<{
    reportRequestDetails: EquifaxReportRequestDetailsSchemaType;
  }>();

  const reportMethod = watch('reportRequestDetails.reportMethod');

  return (
    <Stack>
      <LayoutGrid spacing={2} breakPoints={breakPoints}>
        {!isScoreseeker && (
          <FieldWrapper
            fieldId={'reportMethod'}
            label={'Report Method'}
            error={!!errors.reportRequestDetails?.reportMethod}
            errorMessage={errors.reportRequestDetails?.reportMethod?.message}
            renderField={() => (
              <ToggleButtonField name="reportRequestDetails.reportMethod" control={control}>
                {Object.values(EquifaxReportMethodEnum).map((option) => (
                  <ToggleButton value={option} key={option}>
                    {option}
                  </ToggleButton>
                ))}
              </ToggleButtonField>
            )}
          />
        )}

        {reportMethod === EquifaxReportMethodEnum.FileNumber && (
          <FieldWrapper
            fieldId={'fileNumber'}
            label={'Equifax File Number'}
            error={!!errors.reportRequestDetails?.fileNumber}
            errorMessage={errors.reportRequestDetails?.fileNumber?.message}
            renderField={(error) => <TextField {...register('reportRequestDetails.fileNumber')} error={error} />}
          />
        )}
      </LayoutGrid>

      {reportMethod === EquifaxReportMethodEnum.PersonalDetails && (
        <LayoutGrid spacing={2} breakPoints={breakPoints}>
          <FieldWrapper
            fieldId={'firstname'}
            label={'First Name *'}
            error={!!errors.reportRequestDetails?.firstname}
            errorMessage={errors.reportRequestDetails?.firstname?.message}
            renderField={(error) => <TextField {...register('reportRequestDetails.firstname')} error={error} />}
          />

          <FieldWrapper
            fieldId={'middlename'}
            label={'Middle Name'}
            error={!!errors.reportRequestDetails?.middlename}
            errorMessage={errors.reportRequestDetails?.middlename?.message}
            renderField={(error) => <TextField {...register('reportRequestDetails.middlename')} error={error} />}
          />

          <FieldWrapper
            fieldId={'lastname'}
            label={'Last Name *'}
            error={!!errors.reportRequestDetails?.lastname}
            errorMessage={errors.reportRequestDetails?.lastname?.message}
            renderField={(error) => <TextField {...register('reportRequestDetails.lastname')} error={error} />}
          />

          <FieldWrapper
            fieldId={'gender'}
            label={'Gender *'}
            error={!!errors.reportRequestDetails?.gender}
            errorMessage={errors.reportRequestDetails?.gender?.message}
            renderField={() => (
              <ToggleButtonField name="reportRequestDetails.gender" control={control}>
                {GenderOptions.map((option) => (
                  <ToggleButton key={option.value} value={option.value}>
                    {option.label}
                  </ToggleButton>
                ))}
              </ToggleButtonField>
            )}
          />

          <FieldWrapper
            fieldId={'dateOfBirth'}
            label={'Date of Birth'}
            error={!!errors.reportRequestDetails?.dateOfBirth}
            errorMessage={errors.reportRequestDetails?.dateOfBirth?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="reportRequestDetails.dateOfBirth"
                render={({ field: { value, ...field } }) => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    maxDate={sub(new Date(), { years: 18 })}
                    {...field}
                    slotProps={{
                      textField: { error },
                    }}
                  />
                )}
              />
            )}
          />

          <FieldWrapper
            fieldId={'driversLicenseNumber'}
            label={'Drivers Licence Number'}
            error={!!errors.reportRequestDetails?.driversLicenseNumber}
            errorMessage={errors.reportRequestDetails?.driversLicenseNumber?.message}
            renderField={(error) => (
              <TextField error={error} {...register('reportRequestDetails.driversLicenseNumber')} />
            )}
          />

          <FieldWrapper
            fieldId={'employer'}
            label={'Employer'}
            error={!!errors.reportRequestDetails?.employer}
            errorMessage={errors.reportRequestDetails?.employer?.message}
            renderField={(error) => <TextField {...register('reportRequestDetails.employer')} error={error} />}
          />

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <Typography variant="h4">Address History</Typography>
          </LayoutGridItem>

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <AddressField
              fieldId="currentAddress"
              name="reportRequestDetails.currentAddress"
              label={'Current Address'}
              breakPoints={breakPoints}
            />
          </LayoutGridItem>

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <AddressField
              fieldId="previousAddress"
              name="reportRequestDetails.previousAddress"
              label={'Previous Address'}
              breakPoints={breakPoints}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}
    </Stack>
  );
};
