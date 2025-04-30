import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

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
  return useMutation({
    mutationKey: ['usePrintBusinessApplication'],
    mutationFn: (data: PrintBusinessApplicationRequest) =>
      clientApi.post<App.Data.FileDownloadData>(
        `applications/${application}/enablement/print-business-application`,
        data
      ),
  });
};
