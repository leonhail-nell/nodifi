import { DateFormat } from '@/constants';
import { format } from 'date-fns';
import { useCallback, useState } from 'react';
import { UseFormGetValues, UseFormHandleSubmit } from 'react-hook-form';
import { useDownloadBlob } from '../common';
import { useStatementOfPositionExport } from './useStatementOfPositionExport';
import { StatementOfPositionCalculatorFormSchemaType } from './useStatementOfPositionForm';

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

  return { handleExport };
};
