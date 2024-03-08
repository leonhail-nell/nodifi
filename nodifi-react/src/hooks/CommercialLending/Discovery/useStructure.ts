import { useHttpClientContext } from '@/providers';
import { PartData } from '@/types';
import { useQuery } from '@tanstack/react-query';

export const useStructure = (application?: string, id?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<PartData>({
    queryKey: ['getRoleTreeStructure', id],
    queryFn: () => client.get(`applications/${application}/roleTree/${id}`),
    enabled: !!id && !!application,
  });
};
