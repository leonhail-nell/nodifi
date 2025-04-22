import { Stack } from '@mui/material';
import { Control } from 'react-hook-form';
import { TypeOfProductType } from '../../constants';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { AmortisationCalculatorAction } from './AmortisationCalculatorAction.component';
import { AmortisationCalculatorSummaryValues } from './AmortisationCalculatorSummaryValues.component';

type AmortisationCalculatorSummaryProps = {
  type: TypeOfProductType;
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
  regularRepayment: string;
  totalRepayments: string;
  totalInterestPayable: string;
  onCalculate: () => void;
  onEditRegularRepayment?: () => void;
  showError: boolean;
  errorMessage?: string;
  isLoading?: boolean;
  showRegularRepaymentAdjustment?: boolean;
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
  totalRepayments,
  totalInterestPayable,
  onCalculate,
  onEditRegularRepayment,
  isLoading,
  errorMessage,
  showRegularRepaymentAdjustment = false,
  showError = false,
}: AmortisationCalculatorSummaryProps) => {
  return (
    <Stack spacing={2} width={'100%'}>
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
        regularRepayment={regularRepayment}
        totalRepayments={totalRepayments}
        totalInterestPayable={totalInterestPayable}
        onEditRegularRepayment={onEditRegularRepayment}
        showRegularRepaymentAdjustment={showRegularRepaymentAdjustment}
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
