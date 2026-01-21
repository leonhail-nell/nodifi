import { EnablementEnumsBrokerageMethod, EnumsApplicationsProductType, EnumsFinancialMethod } from '@nodifi/types';
import { fromIsoDate } from '@nodifi/utils';
import debounce from 'lodash/debounce';
import { useEffect, useMemo, useState } from 'react';
import { UseFormHandleSubmit, UseFormSetValue, UseFormWatch } from 'react-hook-form';
import { isRequiredAmountEnabled } from '../../constants';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';
import { useLoanDetailsCalculation } from './useLoanDetailsCalculation';

export const useCalculatedLoanFields = (
  application: string | undefined,
  setValue: UseFormSetValue<EditLoanSpecificDetailsSchemaType>,
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>,
  handleSubmit: UseFormHandleSubmit<EditLoanSpecificDetailsSchemaType>
) => {
  const [input, setInput] = useState<EditLoanSpecificDetailsSchemaType>();
  const loanDetailsCalculation = useLoanDetailsCalculation({ application, data: input });
  const { data, isSuccess } = loanDetailsCalculation;

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(
          (formState) => setInput(structuredClone(formState)),
          (errors) => console.error(errors)
        )();
      }, 400),
    [handleSubmit, setInput]
  );

  useEffect(() => {
    if (input === undefined) {
      handleSubmit((formState) => {
        if (formState.productType !== undefined) {
          setInput(structuredClone(formState));
        }
      })();
    }
  }, [input, setInput, handleSubmit]);

  useEffect(() => {
    const { unsubscribe } = watch((values, { name, type }) => {
      const requiresEffect =
        type === 'change' ||
        (type === undefined && values.productType !== input?.productType) ||
        (type === undefined && name === 'structuredPayments');

      if (!requiresEffect) {
        return;
      }

      const productTypeEffected = values.productType !== input?.productType;

      const effectedValuesHaveChanged = [
        'productType',
        'requiredLoanAmount',
        'paymentFrequency',
        'paymentTerm',
        'loanRate',
        'baseRate',
        'paymentTerms',
        'monthlyAccountFees',
        'feeRequirements.originationFee',
        'feeRequirements.originationFeeFinanced',
        'feeRequirements.riskFee',
        'feeRequirements.riskFeeFinanced',
        'feeRequirements.ppsrFee',
        'feeRequirements.ppsrFeeFinanced',
        'feeRequirements.establishmentFee',
        'feeRequirements.establishmentFeeFinanced',
        'feeRequirements.otherBankFees',
        'feeRequirements.otherBankFeesFinance',
        'balloon.method',
        'balloon.amount',
        'balloon.percentage',
        'brokerage.method',
        'brokerage.amountIncGst',
        'brokerage.amountExGst',
        'brokerage.percentageExGst',
        'monthlyRepayment',
        'isMonthlyRepaymentAdjusted',
        'regularRepayment',
        'isRegularRepaymentAdjusted',
        'isEffectiveRateAdjusted',
        'paymentTerm',
        'paymentFrequency',
        'settlementDate',
        'estimatedSettlement',
        'isCarLoan',
        'lctApplies',
        'itcApplies',
        'gstFreeAmount',
      ].includes(name ?? '');

      const structuredPaymentsHaveChanged = name?.includes('structuredPayments');

      if (effectedValuesHaveChanged || structuredPaymentsHaveChanged || productTypeEffected) {
        debouncedHandleSubmit();

        return;
      }
    });

    return () => unsubscribe();
  }, [watch, debouncedHandleSubmit, input?.productType]);

  useEffect(() => {
    if (!isSuccess) {
      return;
    }

    setValue('totalAmountFinanced', data.amountFinanced.value);
    setValue('monthlyRepayment', data.monthlyRepayment.value);
    setValue('paymentTermInMonths', data.paymentTermInMonths.toString());
    setValue('maturityDate', data.maturityDate ? fromIsoDate(data.maturityDate) : null);

    if (
      data.productType !== EnumsApplicationsProductType.PersonalLoan &&
      data.productType !== EnumsApplicationsProductType.ConsumerLoan &&
      !data.isEffectiveRateAdjusted &&
      Number(data.amortisationOutput?.effectiveRate) > 0
    ) {
      setValue('loanRate', String(data.amortisationOutput?.effectiveRate ?? '0'));
    }

    if (!data.isRegularRepaymentAdjusted && Number(data.regularRepayment.value) > 0) {
      setValue('regularRepayment', data.regularRepayment.value ?? '');
    }

    if (
      data.productType !== EnumsApplicationsProductType.PersonalLoan &&
      data.productType !== EnumsApplicationsProductType.BusinessFunding
    ) {
      if (data.balloon.method === EnumsFinancialMethod.Dollar) {
        setValue('balloon.percentage', data.balloon.percentage.toString());
      } else {
        setValue('balloon.amount', data.balloon.amount.value);
      }
    }

    if (data.brokerageMethod !== EnablementEnumsBrokerageMethod.ExGstPercentage) {
      setValue('brokerage.percentageExGst', data.brokerageExGst.percentage.toString());
    }

    if (data.brokerageMethod !== EnablementEnumsBrokerageMethod.IncGstDollar) {
      setValue('brokerage.amountIncGst', data.brokerageIncGst.amount.value);
    }

    if (data.brokerageMethod !== EnablementEnumsBrokerageMethod.ExGstDollar) {
      setValue('brokerage.amountExGst', data.brokerageExGst.amount.value);
    }

    if (!isRequiredAmountEnabled(data.productType ?? undefined)) {
      setValue('requiredLoanAmount', data.amountRequired.value);
    }
  }, [data, isSuccess, setValue]);

  return loanDetailsCalculation;
};
