import { FieldWrapper, MaskedTextField } from '@/components';
import { DevTool } from '@hookform/devtools';
import { yupResolver } from '@hookform/resolvers/yup';
import { maskitoNumberOptionsGenerator } from '@maskito/kit';
import { Autocomplete, Container, Grid, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { AdapterDateFns } from '@mui/x-date-pickers/AdapterDateFns';
import { DatePicker } from '@mui/x-date-pickers/DatePicker';
import { LocalizationProvider } from '@mui/x-date-pickers/LocalizationProvider';
import { forwardRef, useImperativeHandle } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { applicantSituationFormDefaultValues, applicantSituationFormSchema } from './ApplicantSituationForm.schema';
import { ApplicantSituationFormHandle, ApplicantSituationFormProps } from './ApplicantSituationForm.types';

export const ApplicantSituationForm = forwardRef<ApplicantSituationFormHandle, ApplicantSituationFormProps>(
  (_props, ref) => {
    const {
      formState: { errors, isValid },
      getValues,
      trigger,
      control,
      register,
    } = useForm({
      resolver: yupResolver(applicantSituationFormSchema),
      defaultValues: applicantSituationFormDefaultValues,
      mode: 'onChange',
    });
    useImperativeHandle(ref, () => ({
      isValid() {
        return isValid;
      },
      validate() {
        return trigger();
      },
      getValues() {
        return getValues();
      },
    }));

    return (
      <LocalizationProvider dateAdapter={AdapterDateFns}>
        <Container maxWidth="md">
          <Grid container spacing={2}>
            <Grid item sm={6}>
              <FieldWrapper
                fieldId="dateOfBirth"
                label="Primary Applicant Date Of Birth"
                error={!!errors.dateOfBirth}
                errorMessage={errors.dateOfBirth?.message}
              >
                <Controller
                  control={control}
                  name="dateOfBirth"
                  render={({ field: { onChange, ...field } }) => (
                    <DatePicker
                      format="dd/MM/yyyy"
                      onChange={(value) => {
                        onChange(value);
                      }}
                      {...field}
                      sx={{ width: '100%' }}
                      slotProps={{ textField: { error: !!errors.dateOfBirth, id: 'dateOfBirth' } }}
                    />
                  )}
                />
              </FieldWrapper>
            </Grid>
            <Grid item sm={6}>
              <FieldWrapper
                fieldId="employmentType"
                label="Employment Type"
                error={!!errors.employmentType}
                errorMessage={errors.employmentType?.message}
              >
                <Controller
                  control={control}
                  name="employmentType"
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id="employmentType"
                      onChange={(_, data) => {
                        onChange(data?.value);
                      }}
                      value={[{ label: '1', value: '1' }].find((o) => o.value === value) ?? null}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      options={[{ label: '1', value: '1' }]}
                      renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                    />
                  )}
                />
              </FieldWrapper>
            </Grid>
            <Grid item sm={6}>
              <FieldWrapper
                fieldId="residentialStatus"
                label="Residential Status"
                error={!!errors.residentialStatus}
                errorMessage={errors.residentialStatus?.message}
              >
                <Controller
                  control={control}
                  name="residentialStatus"
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id="residentialStatus"
                      onChange={(_, data) => {
                        onChange(data?.value);
                      }}
                      value={[{ label: '1', value: '1' }].find((o) => o.value === value) ?? null}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      options={[{ label: '1', value: '1' }]}
                      renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
                    />
                  )}
                />
              </FieldWrapper>
            </Grid>
            <Grid item sm={6}>
              <FieldWrapper
                fieldId="hasInvestmentProperty"
                label="Has Investment Property"
                error={!!errors.hasInvestmentProperty}
                errorMessage={errors.hasInvestmentProperty?.message}
              >
                <Controller
                  control={control}
                  name="hasInvestmentProperty"
                  render={({ field }) => (
                    <ToggleButtonGroup {...field} exclusive fullWidth>
                      <ToggleButton sx={{ flexGrow: 1 }} value={'true'}>
                        Yes
                      </ToggleButton>
                      <ToggleButton sx={{ flexGrow: 1 }} value={'false'}>
                        No
                      </ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              </FieldWrapper>
            </Grid>
            <Grid item sm={6}>
              <FieldWrapper
                fieldId="creditDefaults"
                label="Credit Defaults"
                error={!!errors.creditDefaults}
                errorMessage={errors.creditDefaults?.message}
              >
                <Controller
                  control={control}
                  name="creditDefaults"
                  render={({ field }) => (
                    <ToggleButtonGroup {...field} exclusive fullWidth>
                      <ToggleButton sx={{ flexGrow: 1 }} value={'true'}>
                        Yes
                      </ToggleButton>
                      <ToggleButton sx={{ flexGrow: 1 }} value={'false'}>
                        No
                      </ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              </FieldWrapper>
            </Grid>
            <Grid item sm={6}>
              <FieldWrapper
                fieldId="bankruptcyClaimed"
                label="Bankruptcy Claimed In Past"
                error={!!errors.hasCreditScore}
                errorMessage={errors.bankruptcyClaimed?.message}
              >
                <Controller
                  control={control}
                  name="bankruptcyClaimed"
                  render={({ field }) => (
                    <ToggleButtonGroup {...field} exclusive fullWidth>
                      <ToggleButton sx={{ flexGrow: 1 }} value={'true'}>
                        Yes
                      </ToggleButton>
                      <ToggleButton sx={{ flexGrow: 1 }} value={'false'}>
                        No
                      </ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              </FieldWrapper>
            </Grid>
            <Grid item sm={12}>
              <FieldWrapper
                fieldId="hasCreditScore"
                label="Do you know the client's credit score?"
                error={!!errors.hasCreditScore}
                errorMessage={errors.hasCreditScore?.message}
                helpText="By providing both a comprehensive credit score and one score we can provide a more accurate quote"
              >
                <Controller
                  control={control}
                  name="hasCreditScore"
                  render={({ field }) => (
                    <ToggleButtonGroup {...field} exclusive sx={{ width: '50%' }}>
                      <ToggleButton sx={{ flexGrow: 1 }} value={'true'}>
                        Yes
                      </ToggleButton>
                      <ToggleButton sx={{ flexGrow: 1 }} value={'false'}>
                        No
                      </ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              </FieldWrapper>
            </Grid>
            <Grid item sm={6}>
              <FieldWrapper
                fieldId="creditScore"
                label="Comprehensive Credit Score"
                error={!!errors.creditScore}
                errorMessage={errors.creditScore?.message}
              >
                <MaskedTextField
                  id="creditScore"
                  fullWidth
                  ptRegister={register('creditScore')}
                  name={'creditScore'}
                  sx={{ flexGrow: 1 }}
                  error={!!errors.creditScore}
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
              </FieldWrapper>
            </Grid>
            <Grid item sm={6}>
              <FieldWrapper
                fieldId="oneScore"
                label="One Score"
                error={!!errors.oneScore}
                errorMessage={errors.oneScore?.message}
              >
                <MaskedTextField
                  fullWidth
                  id="oneScore"
                  ptRegister={register('oneScore')}
                  name={'oneScore'}
                  sx={{ flexGrow: 1 }}
                  error={!!errors.oneScore}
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
              </FieldWrapper>
            </Grid>
          </Grid>
          <DevTool control={control} />
        </Container>
      </LocalizationProvider>
    );
  }
);
