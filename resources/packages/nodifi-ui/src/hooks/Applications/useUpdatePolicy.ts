import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { PolicyEditFormSchemaType } from '../../schemas';

type useUpdatePolicyRequest = {
  application?: string;
  policy?: string;
  data: PolicyEditFormSchemaType;
};

export const useUpdatePolicy = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, policy, data }: useUpdatePolicyRequest) =>
      clientApi.patch(`applications/${application}/enablement/policies/${policy}`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
