import { useWeightedAverageLeaseExpiryExport } from '@/hooks';
import { type WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '@/schemas';
import { useCallback } from 'react';
import { UseFormHandleSubmit } from 'react-hook-form';

export const useWeightedAverageLeaseExpiryFormExport = (
  handleSubmit: UseFormHandleSubmit<
    WeightedAverageLeaseExpiryCalculatorFormSchemaType,
    WeightedAverageLeaseExpiryCalculatorFormSchemaType
  >
) => {
  const { mutate: calculatorExport, isLoading } = useWeightedAverageLeaseExpiryExport();

  const handleExport = useCallback(
    () =>
      handleSubmit((values: WeightedAverageLeaseExpiryCalculatorFormSchemaType) => {
        calculatorExport(values.input);
      })(),
    [handleSubmit, calculatorExport]
  );

  return { handleExport, isLoading };
};
