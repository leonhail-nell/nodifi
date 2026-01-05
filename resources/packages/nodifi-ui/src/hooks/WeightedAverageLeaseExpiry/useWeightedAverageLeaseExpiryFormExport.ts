import { useCallback } from 'react';
import { UseFormHandleSubmit } from 'react-hook-form';
import { type WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '../../schemas';
import { useWeightedAverageLeaseExpiryExport } from './useWeightedAverageLeaseExpiryExport';

export const useWeightedAverageLeaseExpiryFormExport = (
  handleSubmit: UseFormHandleSubmit<
    WeightedAverageLeaseExpiryCalculatorFormSchemaType,
    WeightedAverageLeaseExpiryCalculatorFormSchemaType
  >
) => {
  const { mutate: calculatorExport, isPending } = useWeightedAverageLeaseExpiryExport();

  const handleExport = useCallback(
    () =>
      handleSubmit((values: WeightedAverageLeaseExpiryCalculatorFormSchemaType) => {
        calculatorExport(values.input);
      })(),
    [handleSubmit, calculatorExport]
  );

  return { handleExport, isLoading: isPending };
};
