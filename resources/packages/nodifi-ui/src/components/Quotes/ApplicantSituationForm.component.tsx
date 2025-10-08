import { Autocomplete, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { NodifiEnumValuesResidentialSituation } from '@nodifi/types';
import { isNull } from '@nodifi/utils';
import { useMemo } from 'react';
import { Control, Controller, UseFormSetValue, useFormState, useWatch } from 'react-hook-form';
import {
  DateFormat,
  LayoutContext,
  TypeOfLayoutContext,
  creditHistoryOptions,
  employmentTypeOptions,
  residentialStatusOptions,
} from '../../constants';
import { ApplicantSituationFormSchemaType, QuoteFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../Forms/MaskedNumberField.component';

export const ApplicantSituationForm = ({
  layoutContext = LayoutContext.inline,
  control,
  setValue,
}: {
  layoutContext?: TypeOfLayoutContext;
  control: Control<QuoteFormSchemaType>;
  setValue: UseFormSetValue<QuoteFormSchemaType>;
}) => {
  const { errors } = useFormState<{ applicantSituation: ApplicantSituationFormSchemaType }>();

  const [hasCreditScore, residentialStatusConsumer] = useWatch({
    control,
    name: ['applicantSituation.hasCreditScore', 'applicantSituation.residentialStatus'],
  });

  const isDrawerContext = useMemo(() => layoutContext === LayoutContext.drawer, [layoutContext]);
  const showInvestmentPropertyField = useMemo(() => {
    return !(
      residentialStatusConsumer === NodifiEnumValuesResidentialSituation.MortgageOwnerOccupied ||
      residentialStatusConsumer === NodifiEnumValuesResidentialSituation.OwnOutright ||
      residentialStatusConsumer === undefined
    );
  }, [residentialStatusConsumer]);

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, lg: isDrawerContext ? 4 : 6 }}>
      <FieldWrapper
        fieldId={'dateOfBirth'}
        label={'Primary Applicant Date Of Birth'}
        error={!!errors.applicantSituation?.dateOfBirth}
        errorMessage={errors.applicantSituation?.dateOfBirth?.message}
        renderField={() => (
          <Controller
            control={control}
            name={'applicantSituation.dateOfBirth'}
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
      <FieldWrapper
        fieldId={'employmentType'}
        label={'Employment Type'}
        error={!!errors.applicantSituation?.employmentType}
        errorMessage={errors.applicantSituation?.employmentType?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name={'applicantSituation.employmentType'}
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id={'employmentType'}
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
      <FieldWrapper
        fieldId={'residentialStatus'}
        label={'Residential Status'}
        error={!!errors.applicantSituation?.residentialStatus}
        errorMessage={errors.applicantSituation?.residentialStatus?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name={'applicantSituation.residentialStatus'}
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
          error={!!errors.applicantSituation?.hasInvestmentProperty}
          errorMessage={errors.applicantSituation?.hasInvestmentProperty?.message}
          renderField={() => (
            <Controller
              control={control}
              name={'applicantSituation.hasInvestmentProperty'}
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
        fieldId={'creditDefaults'}
        label={'Credit Defaults'}
        error={!!errors.applicantSituation?.creditDefaults}
        errorMessage={errors.applicantSituation?.creditDefaults?.message}
        renderField={() => (
          <Controller
            control={control}
            name={'applicantSituation.creditDefaults'}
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
        error={!!errors.applicantSituation?.bankruptcyClaimed}
        errorMessage={errors.applicantSituation?.bankruptcyClaimed?.message}
        renderField={() => (
          <Controller
            control={control}
            name={'applicantSituation.bankruptcyClaimed'}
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
        error={!!errors.applicantSituation?.hasCreditScore}
        errorMessage={errors.applicantSituation?.hasCreditScore?.message}
        helpText={'By providing both a comprehensive credit score and one score we can provide a more accurate quote'}
        renderField={() => (
          <Controller
            control={control}
            name={'applicantSituation.hasCreditScore'}
            render={({ field: { onChange, value, ...field } }) => (
              <ToggleButtonGroup
                {...field}
                value={value}
                onChange={(_, d) => {
                  if (!d) {
                    setValue('applicantSituation.creditScore', '0');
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
          error={!!errors.applicantSituation?.creditScore}
          errorMessage={errors.applicantSituation?.creditScore?.message}
          renderField={(error) => (
            <MaskedNumberField
              fullWidth
              control={control}
              error={error}
              id={'creditScore'}
              name={'applicantSituation.creditScore'}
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
  );
};
