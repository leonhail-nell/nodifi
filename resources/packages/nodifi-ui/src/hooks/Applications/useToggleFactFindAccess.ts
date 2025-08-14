import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useToggleFactFindAccess = {
  application?: string;
};

export const useToggleFactFindAccess = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: useToggleFactFindAccess) =>
      clientApi.patch(`applications/${application}/enablement/client-portal/toggle-fact-find-access`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'details'] });
    },
  });
};
