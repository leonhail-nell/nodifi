import { useHttpClientContext } from '@/providers';
import { EditLoanSpecificDetailsSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useUpdateLoanSpecificDetailsRequest = {
  application?: string;
  data: EditLoanSpecificDetailsSchemaType;
};

export const useUpdateLoanSpecificDetails = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useUpdateLoanSpecificDetailsRequest) =>
      client.patch(`applications/${application}/enablement/loan-details`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries(['useGetLoanSpecificDetails', application]);
      queryClient.resetQueries(['useGetLenderFlow', application]);
      queryClient.resetQueries(['useGetLenderFlow', application]);
      queryClient.resetQueries(['useGetCpddDetails', application]);
    },
  });
};
