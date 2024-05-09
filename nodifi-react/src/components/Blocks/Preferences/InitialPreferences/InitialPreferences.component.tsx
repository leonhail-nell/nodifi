import { CurrencyField, FieldWrapper, LayoutGrid, LayoutGridItem, ToggleButtonField } from '@/components';
import { frequencyOptions, loanReasonOptions, settlementOptions, termOptions } from '@/constants';
import { InitialPreferencesSchemaType } from '@/schemas';
import { NodifiEnumValuesAppLoanType } from '@/types/enums';
import { itemExists } from '@/utils';
import { Autocomplete, TextField, ToggleButton } from '@mui/material';
import { useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export type InitialPreferences = {
  initialPreferences: InitialPreferencesSchemaType;
};

export const InitialPreferences = (props: { loanType: App.Data.Applications.ApplicationData['type'] }) => {
  const { loanType } = props;
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<{ initialPreferences: InitialPreferencesSchemaType }>();

  const UnsecuredLoanTypes = useMemo(
    () => [NodifiEnumValuesAppLoanType.PersonalLoan, NodifiEnumValuesAppLoanType.BusinessFunding],
    []
  );

  const SecuredLoanTypes = useMemo(
    () => [NodifiEnumValuesAppLoanType.ConsumerAsset, NodifiEnumValuesAppLoanType.CommercialAsset],
    []
  );

  return (
    <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6 }}>
      <FieldWrapper
        fieldId={'preferredLoanAmount'}
        label={'Preferred Loan Amount'}
        error={!!errors.initialPreferences?.preferredLoanAmount}
        errorMessage={errors.initialPreferences?.preferredLoanAmount?.message}
        renderField={(error) => (
          <CurrencyField
            id="preferredLoanAmount"
            name="initialPreferences.preferredLoanAmount"
            control={control}
            error={error}
            decimalScale={2}
          />
        )}
      />

      {loanType && itemExists(SecuredLoanTypes, loanType) && (
        <FieldWrapper
          fieldId={'preferredBalloon'}
          label={'Preferred Balloon'}
          error={!!errors.initialPreferences?.preferredBalloon}
          errorMessage={errors.initialPreferences?.preferredBalloon?.message}
          renderField={(error) => (
            <CurrencyField
              id="preferredBalloon"
              name="initialPreferences.preferredBalloon"
              control={control}
              error={error}
              decimalScale={2}
            />
          )}
        />
      )}

      {loanType && itemExists(UnsecuredLoanTypes, loanType) && (
        <FieldWrapper
          fieldId={'personalLoanReason'}
          label={'Loan Reason'}
          error={!!errors.initialPreferences?.personalLoanReason}
          errorMessage={errors.initialPreferences?.personalLoanReason?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="initialPreferences.personalLoanReason"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="personalLoanReason"
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={loanReasonOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={loanReasonOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      )}

      <FieldWrapper
        fieldId={'preferredTerm'}
        label={'Preferred Term'}
        error={!!errors.initialPreferences?.preferredTerm}
        errorMessage={errors.initialPreferences?.preferredTerm?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name="initialPreferences.preferredTerm"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id="preferredTerm"
                onChange={(_, data) => {
                  onChange(data?.value);
                }}
                value={termOptions.find((o) => o.value === value) ?? null}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={termOptions}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
      <FieldWrapper
        fieldId={'preferredSettlement'}
        label={'Preferred Settlement'}
        error={!!errors.initialPreferences?.preferredSettlement}
        errorMessage={errors.initialPreferences?.preferredSettlement?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name="initialPreferences.preferredSettlement"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id="preferredSettlement"
                onChange={(_, data) => {
                  onChange(data?.value);
                }}
                value={settlementOptions.find((o) => o.value === value) ?? null}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={settlementOptions}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
      <FieldWrapper
        fieldId={'preferredPayment'}
        label={'Preferred Payment'}
        error={!!errors.initialPreferences?.preferredPayment}
        errorMessage={errors.initialPreferences?.preferredPayment?.message}
        renderField={(error) => (
          <CurrencyField
            id="preferredPayment"
            name="initialPreferences.preferredPayment"
            control={control}
            error={error}
            decimalScale={2}
          />
        )}
      />
      <FieldWrapper
        fieldId={'preferredFrequency'}
        label={'Preferred Frequency'}
        error={!!errors.initialPreferences?.preferredFrequency}
        errorMessage={errors.initialPreferences?.preferredFrequency?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name="initialPreferences.preferredFrequency"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id="preferredFrequency"
                onChange={(_, data) => {
                  onChange(data?.value);
                }}
                value={frequencyOptions.find((o) => o.value === value) ?? null}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={frequencyOptions}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
      <FieldWrapper
        fieldId={'additionalPayments'}
        label={'Additional Payments'}
        error={!!errors.initialPreferences?.additionalPayments}
        errorMessage={errors.initialPreferences?.additionalPayments?.message}
        renderField={() => (
          <ToggleButtonField id="additionalPayments" name="initialPreferences.additionalPayments" control={control}>
            <ToggleButton sx={{ flexGrow: 1 }} value={true}>
              Yes
            </ToggleButton>
            <ToggleButton sx={{ flexGrow: 1 }} value={false}>
              No
            </ToggleButton>
          </ToggleButtonField>
        )}
      />
      <FieldWrapper
        fieldId={'preferredLender'}
        label={'Preferred Lender'}
        error={!!errors.initialPreferences?.preferredLender}
        errorMessage={errors.initialPreferences?.preferredLender?.message}
        renderField={(error) => (
          <TextField id={'name'} error={error} {...register('initialPreferences.preferredLender')} />
        )}
      />
      <LayoutGridItem xs={12}>
        <FieldWrapper
          fieldId={'lenderReason'}
          label={'Why this lender?'}
          error={!!errors.initialPreferences?.lenderReason}
          errorMessage={errors.initialPreferences?.lenderReason?.message}
          renderField={(error) => (
            <TextField
              id={'lenderReason'}
              error={error}
              {...register('initialPreferences.lenderReason')}
              minRows={6}
              maxRows={6}
              multiline
            />
          )}
        />
      </LayoutGridItem>
    </LayoutGrid>
  );
};
