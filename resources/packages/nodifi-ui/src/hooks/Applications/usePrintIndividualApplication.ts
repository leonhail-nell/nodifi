import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const usePrintIndividualApplication = (application?: string) => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['usePrintIndividualApplication'],
    mutationFn: () =>
      client.post<App.Data.FileDownloadData>(`applications/${application}/enablement/print-individual-application`),
  });
};
