import { AddPersonSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useEditKeyContact = (application?: string) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['editKeyContact'],
    mutationFn: (data: AddPersonSchemaType) =>
      client.patch<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData, AddPersonSchemaType>(
        `applications/${application}/forms/enquiry/key-contacts/${data.personId}`,
        data
      ),
    onSuccess: (data) => {
      queryClient.invalidateQueries({ queryKey: ['getEnquiry'] });
      queryClient.invalidateQueries({ queryKey: ['getKeyContact', application, data.id] });
    },
  });
};
