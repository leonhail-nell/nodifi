import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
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
  return useMutation({
    mutationFn: ({ application, data }: useChangeApplicationTypeRequest) =>
      clientApi.patch(`applications/${application}/enablement/change-application-type`, data),
    onSuccess: () => {
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
