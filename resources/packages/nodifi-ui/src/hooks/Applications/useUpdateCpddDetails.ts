import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useUpdateCpddDetailsRequest = {
  application?: string;
  data: {
    recommendationReason: string;
  };
};

export const useUpdateCpddDetails = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useUpdateCpddDetailsRequest) =>
      client.patch(`applications/${application}/enablement/cpdd`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries(['useGetCPDDDetails', application]);
    },
  });
};
