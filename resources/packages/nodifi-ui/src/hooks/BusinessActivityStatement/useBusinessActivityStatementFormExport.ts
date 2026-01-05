import { useCallback } from 'react';
import { UseFormGetValues } from 'react-hook-form';
import { useBASCalculatorExport } from '../useBASCalculatorExport';
import { BusinessActivityStatementCalculatorFormSchemaType } from '../useBusinessActivityStatementForm';

export const useBusinessActivityStatementFormExport = (
  getValues: UseFormGetValues<BusinessActivityStatementCalculatorFormSchemaType>
) => {
  const { mutate: calculatorExport, isPending } = useBASCalculatorExport();

  const handleExport = useCallback(
    () =>
      calculatorExport({
        name: getValues('input.name'),
        description: getValues('input.description'),
        fiscalQuarters: getValues('input.fiscalQuarters'),
      }),
    [getValues, calculatorExport]
  );

  return { handleExport, isLoading: isPending };
};
