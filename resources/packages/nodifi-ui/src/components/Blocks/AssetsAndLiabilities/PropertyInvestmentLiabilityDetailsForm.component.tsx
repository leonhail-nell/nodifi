import { Autocomplete, Button, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumValuesFinancialInstitution } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { expensesFrequencyOptions } from '../../../constants';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

type LiabilityDetailsProps = {
  liability: string;
  index: number;
  onRemoveLiability: () => void;
  hideToBePaidOut?: boolean;
};

export const PropertyInvestmentLiabilityDetailsForm = ({
  liability,
  index,
  onRemoveLiability,
  hideToBePaidOut = false,
}: LiabilityDetailsProps) => {
  const {
    control,
    formState: { errors },
    register,
    watch,
  } = useFormContext<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>();

  const financialInstitution = watch(`liabilities.${index}.financialInstitution`);

  return (
    <Stack spacing={1}>
      <Stack direction={'row'} justifyContent={'space-between'}>
        <Typography variant={'h6'} color={'textSecondary'}>
          {t(`kinds:${liability}`)}
        </Typography>

        <Button variant={'text'} color={'error'} onClick={onRemoveLiability}>
          Remove
        </Button>
      </Stack>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 3 }}>
        <FieldWrapper
          label={'Amount Owing'}
          fieldId={'amountOwing'}
          error={!!errors.liabilities?.[index]?.amountOwing}
          errorMessage={errors.liabilities?.[index]?.amountOwing?.message}
          renderField={(error) => (
            <CurrencyField
              id={'amountOwing'}
              control={control}
              error={error}
              name={`liabilities.${index}.amountOwing`}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Amount Financed'}
          fieldId={'amountFinanced'}
          error={!!errors.liabilities?.[index]?.amountFinanced}
          errorMessage={errors.liabilities?.[index]?.amountFinanced?.message}
          renderField={(error) => (
            <CurrencyField
              id={'amountFinanced'}
              control={control}
              error={error}
              name={`liabilities.${index}.amountFinanced`}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Financial Institution'}
          fieldId={'financialInstitution'}
          error={!!errors.liabilities?.[index]?.financialInstitution}
          errorMessage={errors.liabilities?.[index]?.financialInstitution?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={`liabilities.${index}.financialInstitution`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'financialInstitution'}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={Object.values(NodifiEnumValuesFinancialInstitution)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        {financialInstitution === NodifiEnumValuesFinancialInstitution.Other && (
          <FieldWrapper
            label={'Other Institution'}
            fieldId={'otherInstitution'}
            error={!!errors.liabilities?.[index]?.otherInstitution}
            errorMessage={errors.liabilities?.[index]?.otherInstitution?.message}
            renderField={() => (
              <TextField id={'otherInstitution'} {...register(`liabilities.${index}.otherInstitution`)} />
            )}
          />
        )}

        {!hideToBePaidOut && (
          <FieldWrapper
            fieldId={'toBePaidOut'}
            label={'To Be Paid Out?'}
            error={!!errors.liabilities?.[index]?.toBePaidOut}
            errorMessage={errors.liabilities?.[index]?.toBePaidOut?.message}
            renderField={() => (
              <ToggleButtonField
                id={'toBePaidOut'}
                name={`liabilities.${index}.toBePaidOut`}
                control={control}
                shouldUnregister
                exclusive
                clearable
              >
                <ToggleButton value={true}>Yes</ToggleButton>
                <ToggleButton value={false}>No</ToggleButton>
              </ToggleButtonField>
            )}
          />
        )}

        <FieldWrapper
          label={'Payment Amount'}
          fieldId={'paymentAmount'}
          error={!!errors.liabilities?.[index]?.paymentAmount}
          errorMessage={errors.liabilities?.[index]?.paymentAmount?.message}
          renderField={(error) => (
            <CurrencyField
              id={'paymentAmount'}
              control={control}
              error={error}
              name={`liabilities.${index}.paymentAmount`}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Payment Frequency'}
          fieldId={'paymentFrequency'}
          error={!!errors.liabilities?.[index]?.paymentFrequency}
          errorMessage={errors.liabilities?.[index]?.paymentFrequency?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={`liabilities.${index}.paymentFrequency`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'paymentFrequency'}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={expensesFrequencyOptions.map((o) => o.value)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </LayoutGrid>
    </Stack>
  );
};
