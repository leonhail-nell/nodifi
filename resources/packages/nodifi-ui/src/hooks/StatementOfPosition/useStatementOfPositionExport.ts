import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { StatementOfPositionCalculatorFormSchemaType } from '../../schemas';
import { useDownload } from '../useDownload';

export const useStatementOfPositionExport = () => {
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['useStatementOfPositionExport'],
    mutationFn: (formData: StatementOfPositionCalculatorFormSchemaType) =>
      clientApi.post<Blob, unknown>(`calculators/statement-of-position/download`, formData.input, {
        responseType: 'blob',
      }),
    onSuccess: (data, { input }) => {
      download({
        data,
        filename: `statement-of-position-${input.name}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}`,
      });
    },
  });
};
