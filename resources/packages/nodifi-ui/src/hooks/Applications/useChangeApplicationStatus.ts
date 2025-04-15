import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { ChangeApplicationStatusSchemaType } from '../../schemas';

interface useChangeApplicationStatusRequest {
  application?: string;
  data: ChangeApplicationStatusSchemaType;
}

export const useChangeApplicationStatus = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useChangeApplicationStatusRequest) =>
      client.patch(`applications/${application}/enablement/change-stage-and-status`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
