import { DateFormat } from '@/constants';
import { useDownloadBlob, useStatementOfPositionExport } from '@/hooks';
import { StatementOfPositionCalculatorFormSchemaType } from '@/schemas';
import { format } from 'date-fns';
import { useCallback, useState } from 'react';
import { UseFormGetValues, UseFormHandleSubmit } from 'react-hook-form';

export const useStatementOfPositionFormExport = (
  getValues: UseFormGetValues<StatementOfPositionCalculatorFormSchemaType>,
  handleSubmit: UseFormHandleSubmit<StatementOfPositionCalculatorFormSchemaType, undefined>
) => {
  const [blobFile, setBlobFile] = useState('');
  const calculatorExport = useStatementOfPositionExport();

  const downloadBlob = useDownloadBlob(
    blobFile,
    `statement-of-position-${getValues('input.name')}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}`
  );

  const handleExport = useCallback(() => {
    handleSubmit((values: StatementOfPositionCalculatorFormSchemaType) => {
      calculatorExport.mutate(values, {
        onSuccess: (file) => {
          setBlobFile(file);
          downloadBlob();
        },
      });
    })();
  }, [handleSubmit, downloadBlob, calculatorExport]);

  const isLoading = calculatorExport.isLoading;

  return { handleExport, isLoading };
};
