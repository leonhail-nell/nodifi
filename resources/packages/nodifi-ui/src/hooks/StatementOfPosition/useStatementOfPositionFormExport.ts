import { useStatementOfPositionExport } from '@/hooks';
import { StatementOfPositionCalculatorFormSchemaType } from '@/schemas';
import { useCallback } from 'react';
import { UseFormHandleSubmit } from 'react-hook-form';

export const useStatementOfPositionFormExport = (
  handleSubmit: UseFormHandleSubmit<
    StatementOfPositionCalculatorFormSchemaType,
    StatementOfPositionCalculatorFormSchemaType
  >
) => {
  const { mutate: calculatorExport, isLoading } = useStatementOfPositionExport();

  const handleExport = useCallback(() => {
    handleSubmit((values: StatementOfPositionCalculatorFormSchemaType) => {
      calculatorExport(values);
    })();
  }, [handleSubmit, calculatorExport]);

  return { handleExport, isLoading };
};
