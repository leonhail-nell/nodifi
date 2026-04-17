import Calculate from '@mui/icons-material/Calculate';
import LockOpen from '@mui/icons-material/LockOpen';
import { InputAdornment, Stack, TextField } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  EnumsApplicationsProductType,
  TypeOfCalculatorsStructuredPaymentsEnumsPaymentFrequency,
  TypeOfEnumsApplicationsProductType,
} from '@nodifi/types';
import { itemExists } from '@nodifi/utils';
import { useCallback, useMemo, useState } from 'react';
import { Control, UseFormSetValue, useWatch } from 'react-hook-form';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { AmortisationCalculatorAction } from './AmortisationCalculatorAction.component';
import { AmortisationCalculatorSummaryValues } from './AmortisationCalculatorSummaryValues.component';

type AmortisationCalculatorSummaryProps = {
  type: TypeOfEnumsApplicationsProductType;
  control: Control<AmortisationCalculatorFormSchemaType>;
  effectiveRate: string;
  amountFinancedExBrokerage: string;
  amountFinancedIncBrokerage: string;
  totalBalancePayable: string;
  claimableGst: string;
  totalAmountFinancedExBrokerage: string;
  netBrokerage: string;
  totalAmountFinancedIncBrokerage: string;
  baseInterestRate: string;
  effectiveInterestRate: string;
  repaymentExGst: string;
  repaymentGstAmount: string;
  repaymentTotalIncGst: string;
  luxuryCarTax: string;
  nonClaimableGst: string;
  gstAmount: string;
  totalAmountFinanced: string;
  paymentFrequency: TypeOfCalculatorsStructuredPaymentsEnumsPaymentFrequency;
  regularRepayment?: string;
  totalRepayments: string;
  totalInterestPayable: string;
  onCalculate: () => void;
  setValue: UseFormSetValue<AmortisationCalculatorFormSchemaType>;
  showError: boolean;
  errorMessage?: string;
  isLoading?: boolean;
};

export const AmortisationCalculatorSummary = ({
  type,
  control,
  effectiveRate,
  amountFinancedExBrokerage,
  amountFinancedIncBrokerage,
  totalAmountFinanced,
  totalBalancePayable,
  claimableGst,
  totalAmountFinancedExBrokerage,
  netBrokerage,
  totalAmountFinancedIncBrokerage,
  baseInterestRate,
  effectiveInterestRate,
  repaymentExGst,
  repaymentGstAmount,
  repaymentTotalIncGst,
  luxuryCarTax,
  nonClaimableGst,
  gstAmount,
  regularRepayment,
  paymentFrequency,
  totalRepayments,
  totalInterestPayable,
  onCalculate,
  setValue,
  isLoading,
  errorMessage,
  showError = false,
}: AmortisationCalculatorSummaryProps) => {
  const [isRepaymentAdjusted, setIsRepaymentAdjusted] = useState<boolean>(false);
  const regularRepaymentAdjustment = useWatch({
    control,
    name: 'regularRepaymentAdjustment',
  });

  const isRegularRepaymentAdjusted = useMemo(
    () => Number(regularRepaymentAdjustment) > 0 || isRepaymentAdjusted,
    [isRepaymentAdjusted, regularRepaymentAdjustment]
  );

  const handleRegularRepaymentAdjusted = useCallback(() => {
    if (isRegularRepaymentAdjusted) {
      setIsRepaymentAdjusted(false);
      setValue('regularRepaymentAdjustment', '', {
        shouldDirty: true,
      });
      return;
    }
    setValue('regularRepaymentAdjustment', regularRepayment ?? '', {
      shouldDirty: true,
    });
    setIsRepaymentAdjusted(true);
  }, [isRegularRepaymentAdjusted, regularRepayment, setValue]);

  return (
    <Stack spacing={2} width={'100%'}>
      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }} alignItems={'center'}>
        <FieldWrapper
          fieldId={'regularRepaymentAdjustment'}
          label={t(`regularRepaymentLabel.${type}`, { ns: 'amortisationCalculator' })}
          tooltip={
            "Unlock to enter a manual value. When set to 'calculate', the value will automatically populate based on the loan calculator values."
          }
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              control={control}
              name={'regularRepaymentAdjustment'}
              error={error}
              decimalScale={2}
              disabled={!isRegularRepaymentAdjusted}
              endAdornment={
                type !== EnumsApplicationsProductType.BusinessFunding && (
                  <>
                    <InputAdornment position={'end'}>
                      &nbsp;/{t(paymentFrequency, { ns: 'frequencySingularSuffix' })}
                    </InputAdornment>
                    <InputAdornment position={'end'} onClick={handleRegularRepaymentAdjusted}>
                      {isRegularRepaymentAdjusted ? (
                        <>
                          <Calculate /> Calculate
                        </>
                      ) : (
                        <>
                          <LockOpen /> Unlock
                        </>
                      )}
                    </InputAdornment>
                  </>
                )
              }
              value={regularRepayment}
              placeholder={'0.00'}
            />
          )}
        />
        {itemExists(
          [
            EnumsApplicationsProductType.ChattelMortgageSSA,
            EnumsApplicationsProductType.LeaseNovatedLease,
            EnumsApplicationsProductType.RentalOperatingLease,
            EnumsApplicationsProductType.InsurancePremiumFunding,
          ],
          type
        ) && (
          <FieldWrapper
            fieldId={'effectiveRate'}
            label={'Effective Rate'}
            renderField={(_, id) => (
              <TextField
                id={id}
                value={effectiveRate}
                disabled={true}
                slotProps={{
                  htmlInput: {
                    style: { textAlign: 'right' },
                  },
                }}
              />
            )}
          />
        )}
      </LayoutGrid>
      <AmortisationCalculatorSummaryValues
        type={type}
        effectiveRate={effectiveRate}
        amountFinancedExBrokerage={amountFinancedExBrokerage}
        amountFinancedIncBrokerage={amountFinancedIncBrokerage}
        totalAmountFinanced={totalAmountFinanced}
        totalBalancePayable={totalBalancePayable}
        claimableGst={claimableGst}
        totalAmountFinancedExBrokerage={totalAmountFinancedExBrokerage}
        netBrokerage={netBrokerage}
        totalAmountFinancedIncBrokerage={totalAmountFinancedIncBrokerage}
        baseInterestRate={baseInterestRate}
        effectiveInterestRate={effectiveInterestRate}
        repaymentExGst={repaymentExGst}
        repaymentGstAmount={repaymentGstAmount}
        repaymentTotalIncGst={repaymentTotalIncGst}
        luxuryCarTax={luxuryCarTax}
        nonClaimableGst={nonClaimableGst}
        gstAmount={gstAmount}
        totalRepayments={totalRepayments}
        totalInterestPayable={totalInterestPayable}
      />

      <AmortisationCalculatorAction
        control={control}
        showError={showError}
        errorMessage={errorMessage}
        onClick={onCalculate}
        isLoading={isLoading}
      />
    </Stack>
  );
};
