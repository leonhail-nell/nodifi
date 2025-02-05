import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useToggleApplicationLocked = {
  application?: string;
};

export const useToggleApplicationLocked = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: useToggleApplicationLocked) =>
      client.patch(`applications/${application}/enablement/toggle-application-locked`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
