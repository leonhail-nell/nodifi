import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export interface PrintBusinessApplicationRequest {
  applicationSummary: boolean;
  securities: boolean;
  references: boolean;
  structures: Array<{
    id: string;
  }>;
  businesses: Array<{
    id: string;
    income: boolean;
    assetsAndLiabilities: boolean;
  }>;
  people: Array<{
    id: string;
    creditDetails: boolean;
    addressHistory: boolean;
    income: boolean;
    assetsAndLiabilities: boolean;
    expenses: boolean;
  }>;
}

export const usePrintBusinessApplication = (application?: string) => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['usePrintBusinessApplication'],
    mutationFn: (data: PrintBusinessApplicationRequest) =>
      client.post<App.Data.FileDownloadData>(`applications/${application}/enablement/print-business-application`, data),
  });
};
