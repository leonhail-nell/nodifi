import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseChangePrimaryEntityParams = {
  application: string;
  id: string;
};

export const useChangePrimaryEntity = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['changePrimaryEntity'],
    mutationFn: ({ application, id }: UseChangePrimaryEntityParams) =>
      clientApi.patch<App.ApplicationForms.Data.Responses.BusinessData, string>(
        `applications/${application}/forms/enquiry/business/${id}/make-primary`
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'role-tree'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'details'] });
    },
  });
};
