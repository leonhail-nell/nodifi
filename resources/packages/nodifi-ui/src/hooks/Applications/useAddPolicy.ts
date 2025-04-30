import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { PolicyEditFormSchemaType } from '../../schemas';

type AddPolicyRequest = {
  application: string;
  data: PolicyEditFormSchemaType;
};

export const useAddPolicy = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddPolicyRequest) =>
      clientApi.post<App.Enablement.Data.Responses.PolicyData>(`applications/${application}/enablement/policies`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
