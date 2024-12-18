import { BusinessActivityStatementCalculatorFormSchemaType, useBASCalculatorExport } from '@/hooks';
import { useCallback } from 'react';
import { UseFormGetValues } from 'react-hook-form';

export const useBusinessActivityStatementFormExport = (
  getValues: UseFormGetValues<BusinessActivityStatementCalculatorFormSchemaType>
) => {
  const { mutate: calculatorExport, isLoading } = useBASCalculatorExport();

  const handleExport = useCallback(
    () =>
      calculatorExport({
        name: getValues('input.name'),
        description: getValues('input.description'),
        fiscalQuarters: getValues('input.fiscalQuarters'),
      }),
    [getValues, calculatorExport]
  );

  return { handleExport, isLoading };
};
