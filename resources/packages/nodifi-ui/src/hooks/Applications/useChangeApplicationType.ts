import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { ChangeApplicationTypeSchemaType } from '../../schemas';

type UseChangeApplicationType = {
  onSuccess?: () => void;
  onError?: () => void;
};

interface useChangeApplicationTypeRequest {
  application?: string;
  data: ChangeApplicationTypeSchemaType;
}

export const useChangeApplicationType = ({ onSuccess, onError }: UseChangeApplicationType = {}) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useChangeApplicationTypeRequest) =>
      clientApi.patch(`applications/${application}/enablement/change-application-type`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
      queryClient.invalidateQueries({ queryKey: ['calculators', application] });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
