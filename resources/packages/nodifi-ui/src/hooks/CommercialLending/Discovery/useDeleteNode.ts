import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteNode = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteNode'],
    mutationFn: ({ application, node }: { application?: string; node?: string }) =>
      client.delete(`applications/${application}/forms/role-tree/${node}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useRoleTree'] });
      queryClient.invalidateQueries({ queryKey: ['getCalculators'] });
      queryClient.invalidateQueries({ queryKey: ['useExistingBusinesses'] });
      queryClient.invalidateQueries({ queryKey: ['useExistingPeople'] });
      queryClient.invalidateQueries({ queryKey: ['getNode'] });
      queryClient.invalidateQueries({ queryKey: ['useScenario'] });
      queryClient.resetQueries({ queryKey: ['useEntityStructureRoleTree'] });
    },
  });
};
