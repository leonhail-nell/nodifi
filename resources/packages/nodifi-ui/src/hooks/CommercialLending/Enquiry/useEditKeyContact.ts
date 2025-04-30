import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AddPersonSchemaType } from '../../../schemas';

type UseEditKeyContactParams = AddPersonSchemaType & { application: string };

export const useEditKeyContact = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['editKeyContact'],
    mutationFn: ({ application, ...data }: UseEditKeyContactParams) =>
      clientApi.patch<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData, AddPersonSchemaType>(
        `applications/${application}/forms/enquiry/key-contacts/${data.personId}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
    },
  });
};
