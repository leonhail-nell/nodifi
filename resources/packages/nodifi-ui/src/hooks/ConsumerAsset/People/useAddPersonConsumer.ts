import { useHttpClientContext } from '@/providers';
import { AddPersonConsumerFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['usePerson'] });
      queryClient.resetQueries({ queryKey: ['usePeople'] });
      queryClient.resetQueries({ queryKey: ['useApplicants'] });
    },
  });
};
