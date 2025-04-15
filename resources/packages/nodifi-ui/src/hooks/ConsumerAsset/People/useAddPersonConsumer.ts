import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AddPersonConsumerFormSchemaType } from '../../../schemas';
import { QueryKeys } from '../../../utils';

type AddPersonConsumerRequest = {
  application: string;
  data: AddPersonConsumerFormSchemaType;
};

export const useAddPersonConsumer = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddPersonConsumerRequest) => {
      const requestData = data.selectExisting
        ? { selectExisting: data.selectExisting, existingContact: data.existingContact, partKind: data.partKind }
        : data;

      return client.post<App.ApplicationForms.Data.Responses.PersonData>(
        `applications/${application}/forms/people`,
        requestData
      );
    },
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
