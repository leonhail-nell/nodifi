import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AddPersonSchemaType } from '../../../schemas';

type UseEditKeyContactParams = AddPersonSchemaType & { application: string };

export const useEditKeyContact = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['editKeyContact'],
    mutationFn: ({ application, ...data }: UseEditKeyContactParams) =>
      client.patch<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData, AddPersonSchemaType>(
        `applications/${application}/forms/enquiry/key-contacts/${data.personId}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
    },
  });
};
