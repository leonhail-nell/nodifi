import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../../constants';
import { useHttpClientContext } from '../../../providers';
import { useDownload } from '../../useDownload';

type DownloadPersonStatementOfPosition = {
  application: string;
  person?: string;
};

export const useDownloadPersonStatementOfPosition = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useDownloadPersonStatementOfPosition'],
    mutationFn: ({ application, person }: DownloadPersonStatementOfPosition) =>
      client.get<Blob>(
        `applications/${application}/forms/assets-liabilities/people/${person ?? 'household'}/download`,
        undefined,
        {
          responseType: 'blob',
        }
      ),
    onSuccess: (data) => {
      download({
        data,
        filename: `generated-statement-of-position-${format(new Date(), DateFormat.DAY_MONTH_YEAR)}`,
      });
    },
  });
};
