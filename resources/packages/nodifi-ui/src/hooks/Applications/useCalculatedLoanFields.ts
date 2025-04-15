import { EnablementEnumsBrokerageMethod, EnumsApplicationsProductType, EnumsFinancialMethod } from '@nodifi/types';
import { useEffect, useState } from 'react';
import { UseFormHandleSubmit, UseFormSetValue, UseFormWatch } from 'react-hook-form';
import { isRequiredAmountEnabled } from '../../constants';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';
import { useDebounce } from '../useDebounce';
import { useLoanDetailsCalculation } from './useLoanDetailsCalculation';

export const useCalculatedLoanFields = (
  application: string | undefined,
  setValue: UseFormSetValue<EditLoanSpecificDetailsSchemaType>,
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>,
  handleSubmit: UseFormHandleSubmit<EditLoanSpecificDetailsSchemaType>
) => {
  const [input, setInput] = useState<EditLoanSpecificDetailsSchemaType>();
  const debouncedInput = useDebounce(input, 300);
  const { data, isSuccess } = useLoanDetailsCalculation({ application, data: debouncedInput });

  useEffect(() => {
    const { unsubscribe } = watch((_, { name, type }) => {
      if (type !== 'change' || name === undefined) {
        return;
      }

      const productTypeHasChanged = name === 'productType';

      const totalAmountFinancedRequiredUpdating = [
        'requiredLoanAmount',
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
      ].includes(name);

      if (productTypeHasChanged || totalAmountFinancedRequiredUpdating) {
        handleSubmit((formState) => setInput(structuredClone(formState)))();
      }
    });

    return () => unsubscribe();
  }, [watch, setInput, handleSubmit]);

  useEffect(() => {
    if (!isSuccess) {
      return;
    }

    setValue('totalAmountFinanced', data.amountFinanced.value);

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
};
