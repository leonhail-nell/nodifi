import { LenderResourceResponse } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export interface LenderResourcesQuery {
  type?: 'knowledge' | 'lender_hub';
}

export const useLenderResources = ({ type }: LenderResourcesQuery) => {
  const { client } = useHttpClientContext();

  return {
    getLenderResources: useQuery<LenderResourceResponse>({
      queryKey: ['getLenderResources'],
      queryFn: () => client.get('lender-resources/broker-bible', { type }),
    }),
  };
};
