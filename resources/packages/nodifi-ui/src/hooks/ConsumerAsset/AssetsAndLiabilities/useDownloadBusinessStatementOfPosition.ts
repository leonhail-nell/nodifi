import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../../constants';
import { useDownload } from '../../useDownload';

type DownloadBusinessStatementOfPosition = {
  application: string;
  business: string;
};

export const useDownloadBusinessStatementOfPosition = () => {
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadBusinessStatementOfPosition'],
    mutationFn: ({ application, business }: DownloadBusinessStatementOfPosition) =>
      clientApi.get<Blob>(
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
