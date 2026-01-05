import { useCallback } from 'react';
import { UseFormHandleSubmit } from 'react-hook-form';
import { mapWithIndexAndFilterInvalidRows } from './usePropertyDevelopmentFundingWorksheet';
import { usePropertyDevelopmentFundingWorksheetExport } from './usePropertyDevelopmentFundingWorksheetExport';
import { PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType } from './usePropertyDevelopmentFundingWorksheetForm';

export const usePropertyDevelopmentFundingWorksheetFormExport = (
  handleSubmit: UseFormHandleSubmit<
    PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType,
    PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType
  >
) => {
  const { mutate: calculatorExport, isPending } = usePropertyDevelopmentFundingWorksheetExport();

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

  return { handleExport, isLoading: isPending };
};
