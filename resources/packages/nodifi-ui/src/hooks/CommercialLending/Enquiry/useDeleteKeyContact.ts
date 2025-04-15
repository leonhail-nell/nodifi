import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

type DeleteKeyContactParams = {
  id: string;
  application: string;
};

export const useDeleteKeyContact = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ id, application }: DeleteKeyContactParams) =>
      client.delete(`applications/${application}/forms/enquiry/key-contacts/${id}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
    },
  });
};
