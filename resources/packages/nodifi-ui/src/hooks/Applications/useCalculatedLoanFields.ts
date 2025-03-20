import { isRequiredAmountEnabled } from '@/constants';
import { useDebounce, useLoanDetailsCalculation } from '@/hooks';
import { EditLoanSpecificDetailsSchemaType } from '@/schemas';
import { useEffect, useState } from 'react';
import { UseFormHandleSubmit, UseFormSetValue, UseFormWatch } from 'react-hook-form';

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

    if (!isRequiredAmountEnabled(data.productType ?? undefined)) {
      setValue('requiredLoanAmount', data.amountRequired.value);
    }
  }, [data, isSuccess, setValue]);
};
