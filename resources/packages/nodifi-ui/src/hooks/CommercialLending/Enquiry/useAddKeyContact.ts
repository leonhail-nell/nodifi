import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AddPersonSchemaType } from '../../../schemas';

type AddKeyContactParams = {
  application?: string;
};

type AddKeyContactRequest = AddKeyContactParams &
  (
    | {
        data: {
          selectExisting: true;
          personId: string;
          role?: string;
        };
      }
    | {
        data: {
          selectExisting: false;
          role?: string;
        } & Omit<AddPersonSchemaType, 'personId'>;
      }
  );

export const useAddKeyContact = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useAddKeyContact'],
    mutationFn: (request: AddKeyContactRequest) =>
      client.post<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData, AddKeyContactRequest['data']>(
        `applications/${request.application}/forms/enquiry/key-contacts/`,
        request.data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
    },
  });
};
