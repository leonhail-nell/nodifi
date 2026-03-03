import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AddPersonConsumerDrawerSchemaType } from '../../../schemas';

type AddPersonConsumerRequest = {
  application: string;
  data: AddPersonConsumerDrawerSchemaType;
};

export const useAddPersonConsumer = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddPersonConsumerRequest) => {
      return clientApi.post<App.ApplicationForms.Data.Responses.PersonData>(
        `applications/${application}/forms/people`,
        data
      );
    },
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
        queryKey: queryKeys.applications.availableContacts(application),
      });
    },
  });
};
