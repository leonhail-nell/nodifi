import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { PolicyEditFormSchemaType } from '../../schemas';

type useUpdatePolicyRequest = {
  application?: string;
  policy?: string;
  data: PolicyEditFormSchemaType;
};

export const useUpdatePolicy = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, policy, data }: useUpdatePolicyRequest) =>
      client.patch(`applications/${application}/enablement/policies/${policy}`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
