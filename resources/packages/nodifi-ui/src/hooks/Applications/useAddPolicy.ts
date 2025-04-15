import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { PolicyEditFormSchemaType } from '../../schemas';

type AddPolicyRequest = {
  application: string;
  data: PolicyEditFormSchemaType;
};

export const useAddPolicy = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddPolicyRequest) =>
      client.post<App.Enablement.Data.Responses.PolicyData>(`applications/${application}/enablement/policies`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
