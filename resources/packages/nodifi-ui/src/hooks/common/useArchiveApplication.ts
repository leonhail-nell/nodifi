import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useArchiveApplication = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (guid?: string) => client.patch(`applications/${guid}/archive`),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useApplications'] }),
  });
};
