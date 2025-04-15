import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { useHttpClientContext } from '../../providers';
import { type WeightedAverageLeaseExpiryFormSchemaType } from '../../schemas';
import { useDownload } from '../useDownload';

export const useWeightedAverageLeaseExpiryExport = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useWeightedAverageLeaseExpiryExport'],
    mutationFn: (formData: WeightedAverageLeaseExpiryFormSchemaType) =>
      client.post<Blob, WeightedAverageLeaseExpiryFormSchemaType>(
        `calculators/weighted-average-lease-expiry/download`,
        formData,
        {
          responseType: 'blob',
        }
      ),
    onSuccess: (data, { name }) => {
      download({
        data,
        filename: `weighted-average-lease-expiry-${name}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}`,
      });
    },
  });
};
