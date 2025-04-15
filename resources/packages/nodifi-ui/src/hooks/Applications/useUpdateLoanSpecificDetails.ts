import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';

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
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
      queryClient.invalidateQueries({ queryKey: ['calculators', application] });
    },
  });
};
