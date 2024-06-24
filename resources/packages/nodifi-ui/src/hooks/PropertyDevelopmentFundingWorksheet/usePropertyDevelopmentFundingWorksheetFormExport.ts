import { DateFormat } from '@/constants';
import {
  mapWithIndexAndFilterInvalidRows,
  PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType,
  useDownloadBlob,
  usePropertyDevelopmentFundingWorksheetExport,
} from '@/hooks';
import { format } from 'date-fns';
import { useCallback, useState } from 'react';
import { UseFormGetValues, UseFormHandleSubmit } from 'react-hook-form';

export const usePropertyDevelopmentFundingWorksheetFormExport = (
  getValues: UseFormGetValues<PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType>,
  handleSubmit: UseFormHandleSubmit<PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType, undefined>
) => {
  const [blobFile, setBlobFile] = useState('');
  const downloadBlob = useDownloadBlob(
    blobFile,
    `property-development-funding-worksheet-${getValues('input.calculatorName')}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}`
  );
  const calculatorExport = usePropertyDevelopmentFundingWorksheetExport();

  const handleExport = useCallback(
    () =>
      handleSubmit((values: PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType) => {
        values.input.properties.pop();
        calculatorExport.mutate(
          {
            ...values.input,
            properties: {
              ...mapWithIndexAndFilterInvalidRows(values?.input.properties),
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

  const isLoading = calculatorExport.isLoading;

  return { handleExport, isLoading };
};
