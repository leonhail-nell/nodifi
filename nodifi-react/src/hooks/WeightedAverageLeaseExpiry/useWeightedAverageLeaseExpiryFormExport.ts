import { DateFormat } from '@/constants';
import { useDownloadBlob, useWeightedAverageLeaseExpiryExport } from '@/hooks';
import { type WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '@/schemas';
import { format } from 'date-fns';
import { useCallback, useState } from 'react';
import { UseFormGetValues, UseFormHandleSubmit } from 'react-hook-form';

export const useWeightedAverageLeaseExpiryFormExport = (
  getValues: UseFormGetValues<WeightedAverageLeaseExpiryCalculatorFormSchemaType>,
  handleSubmit: UseFormHandleSubmit<WeightedAverageLeaseExpiryCalculatorFormSchemaType, undefined>
) => {
  const [blobFile, setBlobFile] = useState('');
  const downloadBlob = useDownloadBlob(
    blobFile,
    `weighted-average-lease-expiry-${getValues('input.name')}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}`
  );
  const calculatorExport = useWeightedAverageLeaseExpiryExport();

  const handleExport = useCallback(
    () =>
      handleSubmit((values: WeightedAverageLeaseExpiryCalculatorFormSchemaType) => {
        calculatorExport.mutate(values.input, {
          onSuccess: (file) => {
            setBlobFile(file);
            downloadBlob();
          },
        });
      })(),
    [handleSubmit, downloadBlob, calculatorExport]
  );

  const isLoading = calculatorExport.isLoading;

  return { handleExport, isLoading };
};
