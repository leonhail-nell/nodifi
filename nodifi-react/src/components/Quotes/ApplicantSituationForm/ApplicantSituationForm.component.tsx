import { ApplicantSituationFormSchemaType, FieldWrapper, MaskedTextField } from '@/components';
import { DateFormat, creditHistoryOptions, employmentTypeOptions, residentialStatusOptions } from '@/constants';
import { NodifiEnumValuesResidentialSituation } from '@/types/enums';
import { maskitoNumberOptionsGenerator } from '@maskito/kit';
import { Autocomplete, Grid, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { isNull } from 'lodash';
import { Controller, useFormContext } from 'react-hook-form';

export const ApplicantSituationForm = () => {
  const {
    formState: { errors },
    control,
    register,
    watch,
    setValue,
  } = useFormContext<{ applicantSituation: ApplicantSituationFormSchemaType }>();

  const hasCreditScore = watch('applicantSituation.hasCreditScore');
  const residentialStatus = watch('applicantSituation.residentialStatus');

  return (
    <>
      <Grid container spacing={2}>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="dateOfBirth"
            label="Primary Applicant Date Of Birth"
            error={!!errors.applicantSituation?.dateOfBirth}
            errorMessage={errors.applicantSituation?.dateOfBirth?.message}
            renderField={() => (
              <Controller
                control={control}
                name="applicantSituation.dateOfBirth"
                render={({ field: { value, onChange, ...field } }) => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    onChange={(value) => {
                      onChange(value);
                    }}
                    {...field}
                    sx={{ width: '100%' }}
                    slotProps={{ textField: { error: !!errors.applicantSituation?.dateOfBirth, id: 'dateOfBirth' } }}
                  />
                )}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="employmentType"
            label="Employment Type"
            error={!!errors.applicantSituation?.employmentType}
            errorMessage={errors.applicantSituation?.employmentType?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="applicantSituation.employmentType"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="employmentType"
                    onChange={(_, data) => {
                      onChange(data?.value);
                    }}
                    value={employmentTypeOptions.find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={employmentTypeOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="residentialStatus"
            label="Residential Status"
            error={!!errors.applicantSituation?.residentialStatus}
            errorMessage={errors.applicantSituation?.residentialStatus?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="applicantSituation.residentialStatus"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="residentialStatus"
                    onChange={(_, data) => {
                      if (data?.value === 'Mortgage - Owner Occupied' || data?.value === 'Own Outright') {
                        setValue('applicantSituation.hasInvestmentProperty', true);
                      } else {
                        setValue('applicantSituation.hasInvestmentProperty', false);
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
        </Grid>
        {!(
          residentialStatus === NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied ||
          residentialStatus === NodifiEnumValuesResidentialSituation.OwnOutright ||
          residentialStatus === undefined
        ) ? (
          <Grid item sm={6}>
            <FieldWrapper
              fieldId="hasInvestmentProperty"
              label="Has Investment Property"
              error={!!errors.applicantSituation?.hasInvestmentProperty}
              errorMessage={errors.applicantSituation?.hasInvestmentProperty?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="applicantSituation.hasInvestmentProperty"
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
          </Grid>
        ) : (
          <Grid item sm={6} />
        )}
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="creditDefaults"
            label="Credit Defaults"
            error={!!errors.applicantSituation?.creditDefaults}
            errorMessage={errors.applicantSituation?.creditDefaults?.message}
            renderField={() => (
              <Controller
                control={control}
                name="applicantSituation.creditDefaults"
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
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="bankruptcyClaimed"
            label="Bankruptcy Claimed In Past"
            error={!!errors.applicantSituation?.bankruptcyClaimed}
            errorMessage={errors.applicantSituation?.bankruptcyClaimed?.message}
            renderField={() => (
              <Controller
                control={control}
                name="applicantSituation.bankruptcyClaimed"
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
        </Grid>
        <Grid item sm={12}>
          <FieldWrapper
            fieldId="hasCreditScore"
            label="Do you know the client's credit score?"
            error={!!errors.applicantSituation?.hasCreditScore}
            errorMessage={errors.applicantSituation?.hasCreditScore?.message}
            helpText="By providing both a comprehensive credit score and one score we can provide a more accurate quote"
            renderField={() => (
              <Controller
                control={control}
                name="applicantSituation.hasCreditScore"
                render={({ field: { onChange, value, ...field } }) => (
                  <ToggleButtonGroup
                    {...field}
                    value={value}
                    onChange={(_e, d) => (isNull(d) ? undefined : onChange(d))}
                    exclusive
                    sx={{ width: '50%' }}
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
        </Grid>
        {hasCreditScore && (
          <Grid item sm={6}>
            <FieldWrapper
              fieldId="creditScore"
              label="Comprehensive Credit Score"
              error={!!errors.applicantSituation?.creditScore}
              errorMessage={errors.applicantSituation?.creditScore?.message}
              renderField={() => (
                <MaskedTextField
                  id="creditScore"
                  fullWidth
                  ptRegister={register('applicantSituation.creditScore')}
                  name={'applicantSituation.creditScore'}
                  sx={{ flexGrow: 1 }}
                  error={!!errors.applicantSituation?.creditScore}
                  maskOptions={maskitoNumberOptionsGenerator({
                    min: 0,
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
          </Grid>
        )}
      </Grid>
    </>
  );
};
