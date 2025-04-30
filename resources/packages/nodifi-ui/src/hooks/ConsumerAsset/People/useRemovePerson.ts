import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { QueryKeys } from '../../../utils';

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
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.forms.people.all(application) });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'incomes'] });
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.details(application) });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'role-tree', 'people', 'attached'],
      });
    },
  });
};
