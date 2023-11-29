import { useHttpClientContext } from '@/providers';
import { TypeOfEnumsDocument } from '@/types/enums';
import { useQuery } from '@tanstack/react-query';

export const useDocuments = (applicationGuid: string) => {
  const { client } = useHttpClientContext();

  return useQuery<Array<TypeOfEnumsDocument>>({
    queryKey: ['getDocuments', applicationGuid],
    queryFn: () => client.get('documents', { applicationGuid }),
  });
};
