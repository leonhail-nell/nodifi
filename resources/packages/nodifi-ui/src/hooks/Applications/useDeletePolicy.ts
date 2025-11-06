import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeletePolicyRequest = {
  application: string;
  policy: string;
};

export const useDeletePolicy = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, policy }: DeletePolicyRequest) =>
      clientApi.delete(`applications/${application}/enablement/policies/${policy}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'enablement', 'securities'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'enablement', 'loan-details'] });
    },
  });
};
