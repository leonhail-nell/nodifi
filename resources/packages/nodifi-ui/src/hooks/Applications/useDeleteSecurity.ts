import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteSecurityRequest = {
  application: string;
  security: string;
};

export const useDeleteSecurity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, security }: DeleteSecurityRequest) =>
      client.delete(`applications/${application}/enablement/securities/${security}`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries(['useGetSecurities', application]);
      queryClient.resetQueries(['useGetLoanSpecificDetails']);
    },
  });
};
