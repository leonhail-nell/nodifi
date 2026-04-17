import { Box, Divider, Stack } from '@mui/material';
import { EnumsApplicationsProductType, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { useEffect } from 'react';
import { Control, UseFormSetValue, UseFormWatch, useFormState } from 'react-hook-form';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { FeeFinancedRow } from '../Applications/FeesRequirements/FeeFinancedRow.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

type AmortisationCalculatorFeeDetailsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  setValue: UseFormSetValue<AmortisationCalculatorFormSchemaType>;
  watch: UseFormWatch<AmortisationCalculatorFormSchemaType>;
  type: TypeOfEnumsApplicationsProductType;
};

export const AmortisationCalculatorFeeDetails = ({
  control,
  setValue,
  watch,
  type,
}: AmortisationCalculatorFeeDetailsProps) => {
  const { errors } = useFormState({ control });

  useEffect(() => {
    const subscription = watch((value, { type }) => {
      if (type === 'change') {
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
        } = value;

        const totalCosts =
          Number(riskFee) + Number(establishmentFee) + Number(ppsrFee) + Number(otherBankFees) + Number(originationFee);

        const financedCosts =
          (riskFeeFinanced ? Number(riskFee) : 0) +
          (establishmentFeeFinanced ? Number(establishmentFee) : 0) +
          (ppsrFeeFinanced ? Number(ppsrFee) : 0) +
          (otherBankFeesFinanced ? Number(otherBankFees) : 0) +
          (originationFeeFinanced ? Number(originationFee) : 0);

        setValue('financedFees', financedCosts.toString());
        setValue('upfrontFees', (totalCosts - financedCosts).toString());
      }
    });

    return () => subscription.unsubscribe();
  }, [setValue, watch]);

  return (
    <Box width={'100%'}>
      <Stack spacing={2} divider={<Divider />}>
        {type !== EnumsApplicationsProductType.InvestmentCommercialProperty && (
          <Stack spacing={2}>
            <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, lg: 4 }}>
              <FeeFinancedRow
                control={control}
                currencyFieldName={'originationFee'}
                checkboxFieldName={'originationFeeFinanced'}
                fieldId={'originationFee'}
                label={'Origination Fee'}
              />

              <FieldWrapper
                fieldId={'lenderRebate'}
                label={'Lender Rebate'}
                error={!!errors.lenderRebate}
                errorMessage={errors.lenderRebate?.message}
                renderField={(error, id) => (
                  <CurrencyField
                    id={id}
                    control={control}
                    name={'lenderRebate'}
                    error={error}
                    decimalScale={2}
                    placeholder={'0.00'}
                  />
                )}
              />
            </LayoutGrid>
          </Stack>
        )}

        <Stack spacing={2}>
          <LayoutGrid container rowSpacing={2} columnSpacing={3} breakPoints={{ xs: 12, sm: 6, lg: 4 }}>
            <FeeFinancedRow
              control={control}
              currencyFieldName={'establishmentFee'}
              checkboxFieldName={'establishmentFeeFinanced'}
              fieldId={'establishmentFee'}
              label={'Establishment Fee'}
            />

            {type !== EnumsApplicationsProductType.InvestmentCommercialProperty && (
              <FeeFinancedRow
                control={control}
                currencyFieldName={'riskFee'}
                checkboxFieldName={'riskFeeFinanced'}
                fieldId={'riskFee'}
                label={'Risk Fee'}
              />
            )}

            {type !== EnumsApplicationsProductType.InvestmentCommercialProperty && (
              <FeeFinancedRow
                control={control}
                currencyFieldName={'ppsrFee'}
                checkboxFieldName={'ppsrFeeFinanced'}
                fieldId={'ppsrFee'}
                label={'PPSR Fee'}
              />
            )}

            <FeeFinancedRow
              control={control}
              currencyFieldName={'otherBankFees'}
              checkboxFieldName={'otherBankFeesFinanced'}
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
                    name={'financedFees'}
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
                    name={'upfrontFees'}
                    decimalScale={2}
                    placeholder={'0.00'}
                    disabled={true}
                  />
                )}
              />
            </LayoutGrid>

            <FieldWrapper
              fieldId={'monthlyFee'}
              label={'Monthly Account Keeping Fees (AKF)'}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'monthlyFee'}
                  error={error}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />
          </LayoutGrid>
        </Stack>
      </Stack>
    </Box>
  );
};
