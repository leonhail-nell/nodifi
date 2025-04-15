import { Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { sub } from 'date-fns';
import { Controller, useFormContext } from 'react-hook-form';
import { DateFormat, EquifaxGenderOptions } from '../../constants';
import { EquifaxReportRequestDetailsSchemaType } from '../../schemas';
import { EquifaxReportMethodEnum } from '../../types';
import { LayoutGrid, LayoutGridProps } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';
import { EquifaxAddressField } from './EquifaxAddressField.component';

export type EquifaxReportRequestDetails = {
  reportRequestDetails: EquifaxReportRequestDetailsSchemaType;
};

export interface EquifaxReportRequestDetailsProps {
  isScoreseeker?: boolean;
  breakPoints?: LayoutGridProps['breakPoints'];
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
            fieldId={'firstGivenName'}
            label={'First Name'}
            error={!!errors.reportRequestDetails?.firstGivenName}
            errorMessage={errors.reportRequestDetails?.firstGivenName?.message}
            renderField={(error) => <TextField {...register('reportRequestDetails.firstGivenName')} error={error} />}
          />

          <FieldWrapper
            fieldId={'otherGivenName'}
            label={'Middle Name'}
            error={!!errors.reportRequestDetails?.otherGivenName}
            errorMessage={errors.reportRequestDetails?.otherGivenName?.message}
            renderField={(error) => <TextField {...register('reportRequestDetails.otherGivenName')} error={error} />}
          />

          <FieldWrapper
            fieldId={'familyName'}
            label={'Last Name'}
            error={!!errors.reportRequestDetails?.familyName}
            errorMessage={errors.reportRequestDetails?.familyName?.message}
            renderField={(error) => <TextField {...register('reportRequestDetails.familyName')} error={error} />}
          />

          <FieldWrapper
            fieldId={'gender'}
            label={'Gender'}
            error={!!errors.reportRequestDetails?.gender}
            errorMessage={errors.reportRequestDetails?.gender?.message}
            renderField={() => (
              <ToggleButtonField name="reportRequestDetails.gender" control={control}>
                {EquifaxGenderOptions.map((option) => (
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
            fieldId={'driversLicenceNumber'}
            label={'Drivers Licence Number'}
            error={!!errors.reportRequestDetails?.driversLicenceNumber}
            errorMessage={errors.reportRequestDetails?.driversLicenceNumber?.message}
            renderField={(error) => (
              <TextField error={error} {...register('reportRequestDetails.driversLicenceNumber')} />
            )}
          />

          <FieldWrapper
            fieldId={'employerName'}
            label={'Employer'}
            error={!!errors.reportRequestDetails?.employerName}
            errorMessage={errors.reportRequestDetails?.employerName?.message}
            renderField={(error) => <TextField {...register('reportRequestDetails.employerName')} error={error} />}
          />

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <Typography variant="h4">Address History</Typography>
          </LayoutGridItem>

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <EquifaxAddressField
              fieldId="currentAddress"
              id="currentAddress"
              error={!!errors.reportRequestDetails?.currentAddress}
              errorMessage={errors.reportRequestDetails?.currentAddress?.root?.message}
              name="reportRequestDetails.currentAddress"
              label={'Current Address'}
              breakPoints={breakPoints}
            />
          </LayoutGridItem>

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <EquifaxAddressField
              fieldId="previousAddress"
              id="previousAddress"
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
