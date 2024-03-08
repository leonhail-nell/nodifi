import { useHttpClientContext } from '@/providers';
import { PartData } from '@/types';
import { useQuery } from '@tanstack/react-query';

export const useRoleTree = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<PartData[]>({
    queryKey: ['useGroupsStructure', application],
    queryFn: () => client.get(`applications/${application}/useRoleTree`),
    enabled: !!application,
  });
};
