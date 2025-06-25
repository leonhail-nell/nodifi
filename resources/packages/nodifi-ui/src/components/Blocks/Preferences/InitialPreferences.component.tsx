import { Autocomplete, TextField, ToggleButton } from '@mui/material';
import { NodifiEnumValuesLoanType } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { frequencyOptions, loanReasonOptions, settlementOptions, termOptions } from '../../../constants';
import { InitialPreferencesSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

export type InitialPreferences = {
  initialPreferences: InitialPreferencesSchemaType;
};

type InitialPreferencesProps = {
  loanType?: App.Data.Applications.LoanData['loanType'];
};

export const InitialPreferences = ({ loanType }: InitialPreferencesProps) => {
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<{ initialPreferences: InitialPreferencesSchemaType }>();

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
            placeholder={''}
            decimalScale={2}
          />
        )}
      />

      {loanType === NodifiEnumValuesLoanType.AssetFinance && (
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
              placeholder={''}
            />
          )}
        />
      )}

      {loanType === NodifiEnumValuesLoanType.Unsecured && (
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
                    onChange(data?.value ?? null);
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
                  onChange(data?.value ?? null);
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
                  onChange(data?.value ?? null);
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
            placeholder={''}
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
                  onChange(data?.value ?? null);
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
          <ToggleButtonField
            id="additionalPayments"
            name="initialPreferences.additionalPayments"
            control={control}
            clearable
          >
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
          <TextField
            id={'preferredLender'}
            error={error}
            {...register('initialPreferences.preferredLender')}
            inputProps={{ maxLength: 255 }}
          />
        )}
      />
      <LayoutGridItem breakPoints={{ xs: 12 }}>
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
