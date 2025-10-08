import { Autocomplete, Stack, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { NodifiEnumValuesIncomeVerificationMethod, NodifiEnumValuesResidentialSituation } from '@nodifi/types';
import { isNull } from '@nodifi/utils';
import { useMemo } from 'react';
import { Control, Controller, UseFormSetValue, useFormState, useWatch } from 'react-hook-form';
import {
  creditHistoryOptions,
  DateFormat,
  employmentTypeCommercialOptions,
  LayoutContext,
  residentialStatusOptions,
  TypeOfLayoutContext,
} from '../../constants';
import { ApplicantSituationFormCommercialSchemaType, QuoteFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../Forms/MaskedNumberField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

export const ApplicantSituationFormCommercial = ({
  layoutContext = LayoutContext.inline,
  control,
  setValue,
}: {
  layoutContext?: TypeOfLayoutContext;
  control: Control<QuoteFormSchemaType>;
  setValue: UseFormSetValue<QuoteFormSchemaType>;
}) => {
  const { errors } = useFormState<{ applicantSituationCommercial: ApplicantSituationFormCommercialSchemaType }>();

  const [isGstRegistered, hasCreditScore, residentialStatus] = useWatch({
    control,
    name: [
      'applicantSituationCommercial.isGstRegistered',
      'applicantSituationCommercial.hasCreditScore',
      'applicantSituationCommercial.residentialStatus',
    ],
  });

  const showInvestmentPropertyField = useMemo(() => {
    return !(
      residentialStatus === NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied ||
      residentialStatus === NodifiEnumValuesResidentialSituation.OwnOutright ||
      residentialStatus === undefined
    );
  }, [residentialStatus]);

  const isDrawerContext = useMemo(() => layoutContext === LayoutContext.drawer, [layoutContext]);

  return (
    <Stack spacing={2}>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, lg: isDrawerContext ? 4 : 6 }}>
        <FieldWrapper
          fieldId={'incomeVerificationMethod'}
          label={'Business Income Verification Method'}
          error={!!errors.applicantSituationCommercial?.incomeVerificationMethod}
          errorMessage={errors.applicantSituationCommercial?.incomeVerificationMethod?.message}
          renderField={() => (
            <ToggleButtonField
              name={'applicantSituationCommercial.incomeVerificationMethod'}
              control={control}
              exclusive
              fullWidth
            >
              <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesIncomeVerificationMethod.FullDocumentation}>
                Full Doc
              </ToggleButton>
              <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesIncomeVerificationMethod.SelfDeclaration}>
                No Doc
              </ToggleButton>
              <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesIncomeVerificationMethod.LiteDocumentation}>
                Lite Doc
              </ToggleButton>
            </ToggleButtonField>
          )}
        />
        <FieldWrapper
          fieldId={'abnRegisteredDate'}
          label={'ABN Registered Date'}
          error={!!errors.applicantSituationCommercial?.abnRegisteredDate}
          errorMessage={errors.applicantSituationCommercial?.abnRegisteredDate?.message}
          renderField={() => (
            <Controller
              control={control}
              name={'applicantSituationCommercial.abnRegisteredDate'}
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
          fieldId={'isGstRegistered'}
          label={'Is The Applicant GST Registered'}
          error={!!errors.applicantSituationCommercial?.isGstRegistered}
          errorMessage={errors.applicantSituationCommercial?.isGstRegistered?.message}
          renderField={() => (
            <Controller
              control={control}
              name={'applicantSituationCommercial.isGstRegistered'}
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
        {isGstRegistered && (
          <FieldWrapper
            fieldId={'gstRegistrationDate'}
            label={'GST Registration Date'}
            error={!!errors.applicantSituationCommercial?.gstRegistrationDate}
            errorMessage={errors.applicantSituationCommercial?.gstRegistrationDate?.message}
            renderField={() => (
              <Controller
                control={control}
                name={'applicantSituationCommercial.gstRegistrationDate'}
                render={({ field: { value, onChange, ...field } }) => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    onChange={(value) => {
                      onChange(value);
                    }}
                    {...field}
                    sx={{ width: '100%' }}
                    slotProps={{
                      textField: {
                        error: !!errors.applicantSituationCommercial?.gstRegistrationDate,
                        id: 'gstRegistrationDate',
                      },
                    }}
                  />
                )}
              />
            )}
          />
        )}
      </LayoutGrid>

      <Stack spacing={2}>
        <Typography variant="h5">Key Person Situation</Typography>

        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, lg: isDrawerContext ? 4 : 6 }}>
          <FieldWrapper
            fieldId={'residentialStatus'}
            label={'Residential Status'}
            error={!!errors.applicantSituationCommercial?.residentialStatus}
            errorMessage={errors.applicantSituationCommercial?.residentialStatus?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'applicantSituationCommercial.residentialStatus'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'residentialStatus'}
                    onChange={(_, data) => {
                      if (data?.value === 'Mortgage - Owner Occupied' || data?.value === 'Own Outright') {
                        setValue('applicantSituation.hasInvestmentProperty', undefined);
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
          {showInvestmentPropertyField && (
            <FieldWrapper
              fieldId={'hasInvestmentProperty'}
              label={'Has Investment Property'}
              error={!!errors.applicantSituationCommercial?.hasInvestmentProperty}
              errorMessage={errors.applicantSituationCommercial?.hasInvestmentProperty?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name={'applicantSituationCommercial.hasInvestmentProperty'}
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
          )}
          <FieldWrapper
            fieldId={'employmentType'}
            label={'Business Type'}
            error={!!errors.applicantSituationCommercial?.employmentType}
            errorMessage={errors.applicantSituationCommercial?.employmentType?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'applicantSituationCommercial.employmentType'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'employmentType'}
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
            fieldId={'creditDefaults'}
            label={'Credit Defaults'}
            error={!!errors.applicantSituationCommercial?.creditDefaults}
            errorMessage={errors.applicantSituationCommercial?.creditDefaults?.message}
            renderField={() => (
              <Controller
                control={control}
                name={'applicantSituationCommercial.creditDefaults'}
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
            fieldId={'bankruptcyClaimed'}
            label={'Bankruptcy Claimed In Past'}
            error={!!errors.applicantSituationCommercial?.bankruptcyClaimed}
            errorMessage={errors.applicantSituationCommercial?.bankruptcyClaimed?.message}
            renderField={() => (
              <Controller
                control={control}
                name={'applicantSituationCommercial.bankruptcyClaimed'}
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
          <FieldWrapper
            fieldId={'hasCreditScore'}
            label={"Do you know the client's credit score?"}
            error={!!errors.applicantSituationCommercial?.hasCreditScore}
            errorMessage={errors.applicantSituationCommercial?.hasCreditScore?.message}
            helpText={
              'By providing both a comprehensive credit score and one score we can provide a more accurate quote'
            }
            renderField={() => (
              <Controller
                control={control}
                name={'applicantSituationCommercial.hasCreditScore'}
                render={({ field: { onChange, value, ...field } }) => (
                  <ToggleButtonGroup
                    {...field}
                    value={value}
                    onChange={(_, d) => {
                      if (!d) {
                        setValue('applicantSituationCommercial.creditScore', '0');
                      }
                      onChange(d);
                    }}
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
          {hasCreditScore && (
            <FieldWrapper
              fieldId={'creditScore'}
              label={'Comprehensive Credit Score'}
              error={!!errors.applicantSituationCommercial?.creditScore}
              errorMessage={errors.applicantSituationCommercial?.creditScore?.message}
              renderField={(error) => (
                <MaskedNumberField
                  fullWidth
                  control={control}
                  error={error}
                  id={'creditScore'}
                  name={'applicantSituationCommercial.creditScore'}
                  minValue={-200}
                  maxValue={1200}
                  thousandSeparator={''}
                  allowNegative
                  sx={{ flexGrow: 1 }}
                />
              )}
            />
          )}
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
