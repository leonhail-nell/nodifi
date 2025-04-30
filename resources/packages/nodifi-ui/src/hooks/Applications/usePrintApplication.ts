import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const usePrintApplication = (application?: string) => {
  return useMutation({
    mutationKey: ['usePrintApplication'],
    mutationFn: () => clientApi.post<App.Data.FileDownloadData>(`applications/${application}/enablement/print`),
  });
};
