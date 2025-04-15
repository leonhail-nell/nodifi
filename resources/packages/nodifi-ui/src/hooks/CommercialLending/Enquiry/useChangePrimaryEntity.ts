import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

type UseChangePrimaryEntityParams = {
  application: string;
  id: string;
};

export const useChangePrimaryEntity = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['changePrimaryEntity'],
    mutationFn: ({ application, id }: UseChangePrimaryEntityParams) =>
      client.patch<App.ApplicationForms.Data.Responses.BusinessData, string>(
        `applications/${application}/forms/enquiry/business/${id}/make-primary`
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'role-tree'] });
    },
  });
};
