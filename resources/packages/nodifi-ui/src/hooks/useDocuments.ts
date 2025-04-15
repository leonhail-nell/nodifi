import { TypeOfEnumsDocument } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useDocuments = (application: string) => {
  const { client } = useHttpClientContext();

  return useQuery<Array<TypeOfEnumsDocument>>({
    queryKey: ['documents', application],
    queryFn: () => client.get('documents', { applicationGuid: application }),
  });
};
