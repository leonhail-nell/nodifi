import { WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '@/components/WeightedAverageLeaseExpiry/WeightedAverageLeaseExpiryForm.schema';
import { DateFormat } from '@/constants';
import { useDownloadBlob, useWeightedAverageLeaseExpiryExport } from '@/hooks';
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
        values.input.leases.pop();
        calculatorExport.mutate(
          {
            ...values.input,
            leases: {
              ...values.input.leases,
            },
          },
          {
            onSuccess: (file) => {
              setBlobFile(file);
              downloadBlob();
            },
          }
        );
      })(),
    [handleSubmit, downloadBlob, calculatorExport]
  );

  return { handleExport };
};
