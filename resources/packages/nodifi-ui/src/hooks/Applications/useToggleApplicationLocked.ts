import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface IUseToggleApplicationLocked {
  application?: string;
}

export const useToggleApplicationLocked = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: IUseToggleApplicationLocked) =>
      clientApi.patch(`applications/${application}/enablement/toggle-application-locked`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
  });
};
