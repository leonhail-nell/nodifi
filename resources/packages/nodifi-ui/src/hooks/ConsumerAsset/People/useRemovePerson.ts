import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type RemovePersonRequest = {
  application: string;
  person: string;
};

export const useRemovePerson = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person }: RemovePersonRequest) =>
      clientApi.patch(`applications/${application}/forms/people/${person}/remove`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.all(application) });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'incomes'] });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.details(application) });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'role-tree', 'people', 'attached'],
      });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'people'],
      });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.roleTree.orphans(application),
      });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.availableContacts(application),
      });
    },
  });
};
