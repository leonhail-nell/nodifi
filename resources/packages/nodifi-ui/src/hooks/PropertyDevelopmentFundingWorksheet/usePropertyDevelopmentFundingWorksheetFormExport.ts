import {
  mapWithIndexAndFilterInvalidRows,
  PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType,
  usePropertyDevelopmentFundingWorksheetExport,
} from '@/hooks';
import { useCallback } from 'react';
import { UseFormHandleSubmit } from 'react-hook-form';

export const usePropertyDevelopmentFundingWorksheetFormExport = (
  handleSubmit: UseFormHandleSubmit<
    PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType,
    PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType
  >
) => {
  const { mutate: calculatorExport, isLoading } = usePropertyDevelopmentFundingWorksheetExport();

  const handleExport = useCallback(
    () =>
      handleSubmit((values: PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType) => {
        calculatorExport({
          ...values.input,
          properties: {
            ...mapWithIndexAndFilterInvalidRows(values?.input.properties),
          },
        });
      })(),
    [handleSubmit, calculatorExport]
  );

  return { handleExport, isLoading };
};
