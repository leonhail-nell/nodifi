import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteLiabilityRequest = {
  application: string;
  liability: string;
};

export const useDeleteLiability = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, liability }: DeleteLiabilityRequest) =>
      client.delete(`applications/${application}/forms/assets-liabilities/liabilities/${liability}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
