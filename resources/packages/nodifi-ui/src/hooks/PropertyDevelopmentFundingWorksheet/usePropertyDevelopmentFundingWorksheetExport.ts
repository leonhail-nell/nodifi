import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useHttpClientContext } from '../../providers';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '../../schemas';
import { useDownload } from '../useDownload';

export const usePropertyDevelopmentFundingWorksheetExport = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['usePropertyDevelopmentFundingWorksheetExport'],
    mutationFn: (formData: PropertyDevelopmentFundingWorksheetSchemaType) =>
      client.post<Blob, PropertyDevelopmentFundingWorksheetSchemaType>(
        `calculators/property-development-funding-worksheet/download`,
        formData,
        { responseType: 'blob' }
      ),
    onSuccess: (data, { calculatorName }) => {
      download({
        data,
        filename: `property-development-funding-worksheet-${calculatorName}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}`,
      });
    },
  });
};
