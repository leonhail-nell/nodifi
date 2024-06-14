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
    mutationFn: ({ application, data }: AddPersonConsumerRequest) =>
      client.post<App.ApplicationForms.Data.Responses.PersonData>(`applications/${application}/forms/people`, data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['usePerson'] });
      queryClient.invalidateQueries({ queryKey: ['useApplicants'] });
    },
  });
};
