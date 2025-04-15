import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useArchiveApplication = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: { application?: string }) => client.patch(`applications/${application}/archive`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
