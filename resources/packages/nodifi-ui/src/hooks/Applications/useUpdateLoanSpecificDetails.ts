import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';

type useUpdateLoanSpecificDetailsRequest = {
  application?: string;
  data: EditLoanSpecificDetailsSchemaType;
};

export const useUpdateLoanSpecificDetails = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useUpdateLoanSpecificDetailsRequest) =>
      clientApi.patch(`applications/${application}/enablement/loan-details`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
      queryClient.invalidateQueries({ queryKey: ['calculators', application] });
    },
  });
};
