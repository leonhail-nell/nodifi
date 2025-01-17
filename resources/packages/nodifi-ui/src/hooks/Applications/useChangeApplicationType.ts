import { useHttpClientContext } from '@/providers';
import { ChangeApplicationTypeSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseChangeApplicationType = {
  onSuccess?: () => void;
  onError?: () => void;
};

interface useChangeApplicationTypeRequest {
  application?: string;
  data: ChangeApplicationTypeSchemaType;
}

export const useChangeApplicationType = ({ onSuccess, onError }: UseChangeApplicationType = {}) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useChangeApplicationTypeRequest) =>
      client.patch(`applications/${application}/enablement/change-application-type`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
