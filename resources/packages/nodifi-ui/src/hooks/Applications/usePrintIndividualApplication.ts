import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const usePrintIndividualApplication = (application?: string) => {
  return useMutation({
    mutationKey: ['usePrintIndividualApplication'],
    mutationFn: () =>
      clientApi.post<App.Data.FileDownloadData>(`applications/${application}/enablement/print-individual-application`),
  });
};
