import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../../constants';
import { useHttpClientContext } from '../../../providers';
import { useDownload } from '../../useDownload';

type DownloadBusinessStatementOfPosition = {
  application: string;
  business: string;
};

export const useDownloadBusinessStatementOfPosition = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadBusinessStatementOfPosition'],
    mutationFn: ({ application, business }: DownloadBusinessStatementOfPosition) =>
      client.get<Blob>(
        `applications/${application}/forms/assets-liabilities/businesses/${business}/download`,
        undefined,
        { responseType: 'blob' }
      ),
    onSuccess: (data) => {
      download({
        data,
        filename: `generated-statement-of-position-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`,
      });
    },
  });
};
