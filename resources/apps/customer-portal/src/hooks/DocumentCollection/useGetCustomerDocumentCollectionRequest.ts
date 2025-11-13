import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetCustomerDocumentCollectionRequest = (
  application?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery({
    queryKey: ['applications', application, 'customer', 'document-collection'],
    queryFn: () =>
      clientApi.get<App.DocumentCollection.Data.Responses.ExistingRequestData>(
        `applications/${application}/customer/document-collection`
      ),
    enabled: !!application,
    ...options,
  });
};
