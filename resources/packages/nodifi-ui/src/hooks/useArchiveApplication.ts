import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useArchiveApplication = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: { application?: string }) => clientApi.patch(`applications/${application}/archive`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
