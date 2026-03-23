import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { ChangeApplicationOwnerSchemaType } from '../../schemas';

interface useChangeApplicationStatusRequest {
  application?: string;
  data: ChangeApplicationOwnerSchemaType;
}

export const useChangeApplicationOwner = () => {
  return useMutation({
    mutationFn: ({ application, data }: useChangeApplicationStatusRequest) =>
      clientApi.patch(`applications/${application}/enablement/change-application-owner`, data),
  });
};
