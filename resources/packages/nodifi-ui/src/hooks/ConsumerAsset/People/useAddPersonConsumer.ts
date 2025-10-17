import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AddPersonConsumerFormSchemaType } from '../../../schemas';

type AddPersonConsumerRequest = {
  application: string;
  data: AddPersonConsumerFormSchemaType;
};

export const useAddPersonConsumer = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddPersonConsumerRequest) => {
      const requestData = data.selectExisting
        ? { selectExisting: data.selectExisting, existingContact: data.existingContact, partKind: data.partKind }
        : data;

      return clientApi.post<App.ApplicationForms.Data.Responses.PersonData>(
        `applications/${application}/forms/people`,
        requestData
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
    },
  });
};
