import { DateFormat } from '@/constants';
import { BusinessActivityStatementCalculatorFormSchemaType, useBASCalculatorExport, useDownloadBlob } from '@/hooks';
import { format } from 'date-fns';
import { useCallback, useState } from 'react';
import { UseFormGetValues } from 'react-hook-form';

export const useBusinessActivityStatementFormExport = (
  getValues: UseFormGetValues<BusinessActivityStatementCalculatorFormSchemaType>
) => {
  const [blobFile, setBlobFile] = useState('');
  const calculatorExport = useBASCalculatorExport();
  const downloadBlob = useDownloadBlob(
    blobFile,
    `business-activity-statement-${getValues('input.name')}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}`
  );

  const handleExport = useCallback(async () => {
    const file = await calculatorExport.mutateAsync({
      name: getValues('input.name'),
      description: getValues('input.description'),
      fiscalQuarters: getValues('input.fiscalQuarters'),
    });

    setBlobFile(file);
    downloadBlob();
  }, [getValues, downloadBlob, calculatorExport]);

  const isLoading = calculatorExport.isLoading;

  return { handleExport, isLoading };
};
