import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteKeyContactParams = {
  id: string;
  application: string;
};

export const useDeleteKeyContact = () => {
  return useMutation({
    mutationFn: ({ id, application }: DeleteKeyContactParams) =>
      clientApi.delete(`applications/${application}/forms/enquiry/key-contacts/${id}`),
  });
};
