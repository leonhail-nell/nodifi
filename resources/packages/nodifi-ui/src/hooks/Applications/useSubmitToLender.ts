import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useSubmitToLenderRequest = {
  application?: string;
};

export const useSubmitToLender = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: useSubmitToLenderRequest) =>
      client.post(`applications/${application}/enablement/submit-to-lender`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
