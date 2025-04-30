import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteKeyContactParams = {
  id: string;
  application: string;
};

export const useDeleteKeyContact = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ id, application }: DeleteKeyContactParams) =>
      clientApi.delete(`applications/${application}/forms/enquiry/key-contacts/${id}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
    },
  });
};
