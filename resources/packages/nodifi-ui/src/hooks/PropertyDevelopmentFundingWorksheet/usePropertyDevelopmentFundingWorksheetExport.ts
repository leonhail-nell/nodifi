import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '../../schemas';
import { useDownload } from '../useDownload';

export const usePropertyDevelopmentFundingWorksheetExport = () => {
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['usePropertyDevelopmentFundingWorksheetExport'],
    mutationFn: (formData: PropertyDevelopmentFundingWorksheetSchemaType) =>
      clientApi.post<Blob, PropertyDevelopmentFundingWorksheetSchemaType>(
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
