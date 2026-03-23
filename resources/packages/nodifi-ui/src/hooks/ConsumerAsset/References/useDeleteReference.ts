import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteReferenceRequest = {
  application: string;
  reference: string;
};

export const useDeleteReference = () => {
  return useMutation({
    mutationFn: ({ application, reference }: DeleteReferenceRequest) =>
      clientApi.delete(`applications/${application}/forms/references/${reference}`),
  });
};
