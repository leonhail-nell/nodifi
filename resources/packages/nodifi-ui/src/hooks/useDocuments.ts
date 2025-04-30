import { clientApi } from '@nodifi/client-api';
import { TypeOfEnumsDocument } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';

export const useDocuments = (application: string) => {
  return useQuery<Array<TypeOfEnumsDocument>>({
    queryKey: ['documents', application],
    queryFn: () => clientApi.get('documents', { applicationGuid: application }),
  });
};
