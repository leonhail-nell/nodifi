import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseChangePrimaryIndividualParams = {
  application: string;
  id: string;
};

export const useChangePrimaryIndividual = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['changePrimaryIndividual'],
    mutationFn: ({ application, id }: UseChangePrimaryIndividualParams) =>
      clientApi.patch<App.ApplicationForms.Data.Responses.PersonData, string>(
        `applications/${application}/forms/enquiry/individual/${id}/make-primary`
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'role-tree'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'details'] });
    },
  });
};
