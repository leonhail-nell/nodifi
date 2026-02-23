import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { ChangeApplicationOwnerSchemaType } from '../../schemas';

interface useChangeApplicationStatusRequest {
  application?: string;
  data: ChangeApplicationOwnerSchemaType;
}

export const useChangeApplicationOwner = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: useChangeApplicationStatusRequest) =>
      clientApi.patch(`applications/${application}/enablement/change-application-owner`, data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['applications'] });
      queryClient.invalidateQueries({ queryKey: ['applications-infinite'] });
    },
  });
};
