import { Divider, MenuItem, Select, Stack } from '@mui/material';
import { EnumsApplicationsProductType } from '@nodifi/types';
import { useEffect, useMemo } from 'react';
import {
  Control,
  Controller,
  UseFormResetField,
  UseFormSetValue,
  UseFormWatch,
  useFormState,
  useWatch,
} from 'react-hook-form';
import { SaleTypeOptions } from '../../../constants';
import { EditLoanSpecificDetailsSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { FeeFinancedRow } from './FeeFinancedRow.component';

type FeesRequirementsProps = {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>;
  setValue: UseFormSetValue<EditLoanSpecificDetailsSchemaType>;
  resetField: UseFormResetField<EditLoanSpecificDetailsSchemaType>;
};

export const FeesRequirements = ({ control, watch, setValue, resetField }: FeesRequirementsProps) => {
  const { errors } = useFormState({ control });

  const productType = useWatch({
    control,
    name: 'productType',
  });

  const showSaleType = useMemo(
    () =>
      productType !== EnumsApplicationsProductType.PersonalLoan &&
      productType !== EnumsApplicationsProductType.InsurancePremiumFunding &&
      productType !== EnumsApplicationsProductType.BusinessFunding,
    [productType]
  );

  const showMonthlyAccountKeepingFee = useMemo(
    () => productType !== EnumsApplicationsProductType.BusinessFunding,
    [productType]
  );

  useEffect(() => {
    const subscription = watch((value, { name, type }) => {
      if (type === 'change' && name?.includes('feeRequirements.') && value.feeRequirements) {
        const {
          riskFee,
          establishmentFee,
          ppsrFee,
          otherBankFees,
          originationFee,
          riskFeeFinanced,
          establishmentFeeFinanced,
          ppsrFeeFinanced,
          otherBankFeesFinanced,
          originationFeeFinanced,
        } = value.feeRequirements;

        const totalCosts =
          Number(riskFee) + Number(establishmentFee) + Number(ppsrFee) + Number(otherBankFees) + Number(originationFee);

        const financedCosts =
          (riskFeeFinanced ? Number(riskFee) : 0) +
          (establishmentFeeFinanced ? Number(establishmentFee) : 0) +
          (ppsrFeeFinanced ? Number(ppsrFee) : 0) +
          (otherBankFeesFinanced ? Number(otherBankFees) : 0) +
          (originationFeeFinanced ? Number(originationFee) : 0);

        setValue('feeRequirements.totalFinancedFees', financedCosts.toString());
        setValue('feeRequirements.totalUpfrontFees', (totalCosts - financedCosts).toString());
      }
    });

    if (!showMonthlyAccountKeepingFee) {
      resetField('monthlyAccountFees', { defaultValue: '' });
    }

    return () => subscription.unsubscribe();
  }, [resetField, setValue, showMonthlyAccountKeepingFee, watch]);

  return (
    <Stack spacing={2} divider={<Divider />}>
      <Stack spacing={2}>
        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, lg: 4 }}>
          {showSaleType && (
            <FieldWrapper
              fieldId={'saleType'}
              label={'Sale Type'}
              error={!!errors.feeRequirements?.saleType}
              errorMessage={errors.feeRequirements?.saleType?.message}
              renderField={(error, id) => (
                <Controller
                  control={control}
                  name={`feeRequirements.saleType`}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Select
                      id={id}
                      inputRef={ref}
                      error={error}
                      onChange={(e) => onChange(e.target.value)}
                      value={value ?? ''}
                      {...field}
                    >
                      {SaleTypeOptions.map((option, index) => (
                        <MenuItem key={index} value={option.value}>
                          {option.label}
                        </MenuItem>
                      ))}
                    </Select>
                  )}
                />
              )}
            />
          )}

          <FeeFinancedRow
            control={control}
            currencyFieldName={'feeRequirements.originationFee'}
            checkboxFieldName={'feeRequirements.originationFeeFinanced'}
            fieldId={'originationFee'}
            label={'Origination Fee'}
          />

          <FieldWrapper
            fieldId={'lenderRebate'}
            label={'Lender Rebate'}
            error={!!errors.feeRequirements?.lenderRebate}
            errorMessage={errors.feeRequirements?.lenderRebate?.message}
            renderField={(error, id) => (
              <CurrencyField
                id={id}
                control={control}
                name={'feeRequirements.lenderRebate'}
                error={error}
                decimalScale={2}
                placeholder={'0.00'}
              />
            )}
          />
        </LayoutGrid>
      </Stack>

      <Stack spacing={2}>
        <LayoutGrid container rowSpacing={2} columnSpacing={3} breakPoints={{ xs: 12, sm: 6, lg: 4 }}>
          <FeeFinancedRow
            control={control}
            currencyFieldName={'feeRequirements.establishmentFee'}
            checkboxFieldName={'feeRequirements.establishmentFeeFinanced'}
            fieldId={'establishmentFee'}
            label={'Establishment Fee'}
          />

          <FeeFinancedRow
            control={control}
            currencyFieldName={'feeRequirements.riskFee'}
            checkboxFieldName={'feeRequirements.riskFeeFinanced'}
            fieldId={'riskFee'}
            label={'Risk Fee'}
          />

          <FeeFinancedRow
            control={control}
            currencyFieldName={'feeRequirements.ppsrFee'}
            checkboxFieldName={'feeRequirements.ppsrFeeFinanced'}
            fieldId={'ppsrFee'}
            label={'PPSR Fee'}
          />

          <FeeFinancedRow
            control={control}
            currencyFieldName={'feeRequirements.otherBankFees'}
            checkboxFieldName={'feeRequirements.otherBankFeesFinanced'}
            fieldId={'otherBankFees'}
            label={'Other Bank Fees'}
          />

          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId={'totalFinancedFees'}
              label={'Total Financed Fees'}
              renderField={(_, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'feeRequirements.totalFinancedFees'}
                  decimalScale={2}
                  placeholder={'0.00'}
                  disabled={true}
                />
              )}
            />

            <FieldWrapper
              fieldId={'totalUpfrontFees'}
              label={'Total Upfront Fees'}
              renderField={(_, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'feeRequirements.totalUpfrontFees'}
                  decimalScale={2}
                  placeholder={'0.00'}
                  disabled={true}
                />
              )}
            />
          </LayoutGrid>

          {showMonthlyAccountKeepingFee && (
            <FieldWrapper
              fieldId={'monthlyAccountFees'}
              label={'Monthly Account Keeping (AKF)'}
              error={!!errors.monthlyAccountFees}
              errorMessage={errors.monthlyAccountFees?.message}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'monthlyAccountFees'}
                  error={error}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />
          )}
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
