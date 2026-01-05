import { useCallback } from 'react';
import { UseFormHandleSubmit } from 'react-hook-form';
import { StatementOfPositionCalculatorFormSchemaType } from '../../schemas';
import { useStatementOfPositionExport } from './useStatementOfPositionExport';

export const useStatementOfPositionFormExport = (
  handleSubmit: UseFormHandleSubmit<
    StatementOfPositionCalculatorFormSchemaType,
    StatementOfPositionCalculatorFormSchemaType
  >
) => {
  const { mutate: calculatorExport, isPending } = useStatementOfPositionExport();

  const handleExport = useCallback(() => {
    handleSubmit((values: StatementOfPositionCalculatorFormSchemaType) => {
      calculatorExport(values);
    })();
  }, [handleSubmit, calculatorExport]);

  return { handleExport, isLoading: isPending };
};
