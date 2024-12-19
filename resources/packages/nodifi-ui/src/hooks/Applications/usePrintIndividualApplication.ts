import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export const usePrintIndividualApplication = (application?: string) => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['usePrintIndividualApplication'],
    mutationFn: () =>
      client.post<App.Data.FileDownloadData>(`applications/${application}/enablement/print-individual-application`),
  });
};
