import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface IUseToggleFactFindAccess {
  application?: string;
}

export const useToggleFactFindAccess = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: IUseToggleFactFindAccess) =>
      clientApi.patch(`applications/${application}/enablement/client-portal/toggle-fact-find-access`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'details'] });
    },
  });
};
