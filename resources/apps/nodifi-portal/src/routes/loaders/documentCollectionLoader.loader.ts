import { clientApi } from '@nodifi/client-api';
import { QueryClient } from '@tanstack/react-query';
import { Params } from 'react-router-dom';

export const documentCollectionLoader = async ({
  params,
  queryClient,
}: {
  params: Params<string>;
  queryClient: QueryClient;
}) => {
  return await queryClient.fetchQuery({
    queryKey: ['document-collection', params.hashId, 'details'],
    queryFn: () => clientApi.get(`document-collection/${params.hashId}/details`),
  });
};
