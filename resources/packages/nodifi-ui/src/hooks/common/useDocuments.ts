import { useHttpClientContext } from '@/providers';
import { TypeOfEnumsDocument } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';

export const useDocuments = (application: string) => {
  const { client } = useHttpClientContext();

  return useQuery<Array<TypeOfEnumsDocument>>({
    queryKey: ['documents', application],
    queryFn: () => client.get('documents', { applicationGuid: application }),
  });
};
