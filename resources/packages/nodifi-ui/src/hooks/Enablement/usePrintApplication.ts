import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export const usePrintApplication = (application?: string) => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['usePrintApplication'],
    mutationFn: () => client.post<App.Data.FileDownloadData>(`applications/${application}/enablement/print`),
  });
};
