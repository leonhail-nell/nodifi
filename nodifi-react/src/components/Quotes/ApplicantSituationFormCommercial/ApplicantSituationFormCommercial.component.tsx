import { ApplicantSituationFormCommercialSchemaType, FieldWrapper, LayoutGrid, MaskedTextField } from '@/components';
import {
  DateFormat,
  creditHistoryOptions,
  employmentTypeCommercialOptions,
  residentialStatusOptions,
} from '@/constants';
import { NodifiEnumValuesIncomeVerificationMethod, NodifiEnumValuesResidentialSituation } from '@/types/enums';
import { maskitoNumberOptionsGenerator } from '@maskito/kit';
import { Autocomplete, Box, Stack, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { isNull } from 'lodash';
import { Controller, useFormContext } from 'react-hook-form';

export const ApplicantSituationFormCommercial = () => {
  const {
    formState: { errors },
    control,
    register,
    watch,
    setValue,
  } = useFormContext<{ applicantSituationCommercial: ApplicantSituationFormCommercialSchemaType }>();

  const isGstRegistered = watch('applicantSituationCommercial.isGstRegistered');
  const hasCreditScore = watch('applicantSituationCommercial.hasCreditScore');
  const residentialStatus = watch('applicantSituationCommercial.residentialStatus');

  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId="incomeVerificationMethod"
          label="Business Income Verification Method"
          error={!!errors.applicantSituationCommercial?.incomeVerificationMethod}
          errorMessage={errors.applicantSituationCommercial?.incomeVerificationMethod?.message}
          renderField={() => (
            <Controller
              control={control}
              name="applicantSituationCommercial.incomeVerificationMethod"
              render={({ field }) => (
                <ToggleButtonGroup {...field} exclusive fullWidth>
                  <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesIncomeVerificationMethod.FullDocumentation}>
                    Full Doc
                  </ToggleButton>
                  <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesIncomeVerificationMethod.NoDocumentation}>
                    Self Doc
                  </ToggleButton>
                  <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesIncomeVerificationMethod.LiteDocumentation}>
                    Lite Doc
                  </ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          )}
        />
        <FieldWrapper
          fieldId="abnRegisteredDate"
          label="ABN Registered Date"
          error={!!errors.applicantSituationCommercial?.abnRegisteredDate}
          errorMessage={errors.applicantSituationCommercial?.abnRegisteredDate?.message}
          renderField={() => (
            <Controller
              control={control}
              name="applicantSituationCommercial.abnRegisteredDate"
              render={({ field: { onChange, value, ...field } }) => (
                <DesktopDatePicker
                  value={value ?? null}
                  format={DateFormat.DAY_MONTH_YEAR}
                  onChange={(value) => {
                    onChange(value);
                  }}
                  {...field}
                  sx={{ width: '100%' }}
                  slotProps={{
                    textField: {
                      error: !!errors.applicantSituationCommercial?.abnRegisteredDate,
                      id: 'abnRegisteredDate',
                    },
                  }}
                />
              )}
            />
          )}
        />
        <FieldWrapper
          fieldId="isGstRegistered"
          label="Is The Applicant GST Registered"
          error={!!errors.applicantSituationCommercial?.isGstRegistered}
          errorMessage={errors.applicantSituationCommercial?.isGstRegistered?.message}
          renderField={() => (
            <Controller
              control={control}
              name="applicantSituationCommercial.isGstRegistered"
              render={({ field: { onChange, value, ...field } }) => (
                <ToggleButtonGroup
                  {...field}
                  value={value}
                  onChange={(_e, d) => (isNull(d) ? undefined : onChange(d))}
                  exclusive
                  fullWidth
                >
                  <ToggleButton sx={{ flexGrow: 1 }} value={true}>
                    Yes
                  </ToggleButton>
                  <ToggleButton sx={{ flexGrow: 1 }} value={false}>
                    No
                  </ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          )}
        />
        {isGstRegistered ? (
          <FieldWrapper
            fieldId="gstRegistrationDate"
            label="GST Registration Date"
            error={!!errors.applicantSituationCommercial?.gstRegistrationDate}
            errorMessage={errors.applicantSituationCommercial?.gstRegistrationDate?.message}
            renderField={() => (
              <Controller
                control={control}
                name="applicantSituationCommercial.gstRegistrationDate"
                render={({ field: { value, ...field } }) => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    {...field}
                    sx={{ width: '100%' }}
                    slotProps={{
                      textField: {
                        error: !!errors.applicantSituationCommercial?.gstRegistrationDate,
                        id: 'abnRegisteredDate',
                      },
                    }}
                  />
                )}
              />
            )}
          />
        ) : (
          <Box />
        )}
      </LayoutGrid>

      <Stack spacing={2}>
        <Typography variant="h5">Key Person Situation</Typography>

        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            fieldId="residentialStatus"
            label="Residential Status"
            error={!!errors.applicantSituationCommercial?.residentialStatus}
            errorMessage={errors.applicantSituationCommercial?.residentialStatus?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="applicantSituationCommercial.residentialStatus"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="residentialStatus"
                    onChange={(_, data) => {
                      if (data?.value === 'Mortgage - Owner Occupied' || data?.value === 'Own Outright') {
                        setValue('applicantSituationCommercial.hasInvestmentProperty', true);
                      } else {
                        setValue('applicantSituationCommercial.hasInvestmentProperty', false);
                      }
                      onChange(data?.value);
                    }}
                    value={residentialStatusOptions.find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={residentialStatusOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
          {!(
            residentialStatus === NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied ||
            residentialStatus === NodifiEnumValuesResidentialSituation.OwnOutright ||
            residentialStatus === undefined
          ) ? (
            <FieldWrapper
              fieldId="hasInvestmentProperty"
              label="Has Investment Property"
              error={!!errors.applicantSituationCommercial?.hasInvestmentProperty}
              errorMessage={errors.applicantSituationCommercial?.hasInvestmentProperty?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="applicantSituationCommercial.hasInvestmentProperty"
                  render={({ field: { onChange, value, ...field } }) => (
                    <ToggleButtonGroup
                      {...field}
                      value={value}
                      onChange={(_e, d) => (isNull(d) ? undefined : onChange(d))}
                      exclusive
                      fullWidth
                    >
                      <ToggleButton sx={{ flexGrow: 1 }} value={true}>
                        Yes
                      </ToggleButton>
                      <ToggleButton sx={{ flexGrow: 1 }} value={false}>
                        No
                      </ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              )}
            />
          ) : (
            <Box />
          )}
          <FieldWrapper
            fieldId="employmentType"
            label="Business Type"
            error={!!errors.applicantSituationCommercial?.employmentType}
            errorMessage={errors.applicantSituationCommercial?.employmentType?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="applicantSituationCommercial.employmentType"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="employmentType"
                    onChange={(_, data) => {
                      onChange(data?.value);
                    }}
                    value={employmentTypeCommercialOptions.find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={employmentTypeCommercialOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
          <FieldWrapper
            fieldId="creditDefaults"
            label="Credit Defaults"
            error={!!errors.applicantSituationCommercial?.creditDefaults}
            errorMessage={errors.applicantSituationCommercial?.creditDefaults?.message}
            renderField={() => (
              <Controller
                control={control}
                name="applicantSituationCommercial.creditDefaults"
                render={({ field }) => (
                  <ToggleButtonGroup {...field} exclusive fullWidth>
                    {creditHistoryOptions.map((creditHistory) => (
                      <ToggleButton key={creditHistory.value} sx={{ flexGrow: 1 }} value={creditHistory.value}>
                        {creditHistory.label}
                      </ToggleButton>
                    ))}
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
          <FieldWrapper
            fieldId="bankruptcyClaimed"
            label="Bankruptcy Claimed In Past"
            error={!!errors.applicantSituationCommercial?.bankruptcyClaimed}
            errorMessage={errors.applicantSituationCommercial?.bankruptcyClaimed?.message}
            renderField={() => (
              <Controller
                control={control}
                name="applicantSituationCommercial.bankruptcyClaimed"
                render={({ field: { onChange, value, ...field } }) => (
                  <ToggleButtonGroup
                    {...field}
                    value={value}
                    onChange={(_e, d) => (isNull(d) ? undefined : onChange(d))}
                    exclusive
                  >
                    <ToggleButton sx={{ flexGrow: 1 }} value={true}>
                      Yes
                    </ToggleButton>
                    <ToggleButton sx={{ flexGrow: 1 }} value={false}>
                      No
                    </ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
          <Box />
          <FieldWrapper
            fieldId="hasCreditScore"
            label="Do you know the client's credit score?"
            error={!!errors.applicantSituationCommercial?.hasCreditScore}
            errorMessage={errors.applicantSituationCommercial?.hasCreditScore?.message}
            helpText="By providing both a comprehensive credit score and one score we can provide a more accurate quote"
            renderField={() => (
              <Controller
                control={control}
                name="applicantSituationCommercial.hasCreditScore"
                render={({ field: { onChange, value, ...field } }) => (
                  <ToggleButtonGroup
                    {...field}
                    value={value}
                    onChange={(_e, d) => (isNull(d) ? undefined : onChange(d))}
                    exclusive
                  >
                    <ToggleButton sx={{ flexGrow: 1 }} value={true}>
                      Yes
                    </ToggleButton>
                    <ToggleButton sx={{ flexGrow: 1 }} value={false}>
                      No
                    </ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
          <Box />
          {hasCreditScore && (
            <FieldWrapper
              fieldId="creditScore"
              label="Comprehensive Credit Score"
              error={!!errors.applicantSituationCommercial?.creditScore}
              errorMessage={errors.applicantSituationCommercial?.creditScore?.message}
              renderField={() => (
                <MaskedTextField
                  id="creditScore"
                  fullWidth
                  ptRegister={register('applicantSituationCommercial.creditScore')}
                  name={'applicantSituationCommercial.creditScore'}
                  sx={{ flexGrow: 1 }}
                  error={!!errors.applicantSituationCommercial?.creditScore}
                  maskOptions={maskitoNumberOptionsGenerator({
                    min: -999,
                    max: 1200,
                    precision: 0,
                    thousandSeparator: '',
                  })}
                  InputProps={{
                    inputProps: { style: { textAlign: 'right' } },
                  }}
                />
              )}
            />
          )}
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
