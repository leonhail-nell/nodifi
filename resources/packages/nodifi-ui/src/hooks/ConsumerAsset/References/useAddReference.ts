import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { ReferenceEditorSchemaType } from '../../../schemas';

type AddReferenceRequest = {
  application: string;
  data: ReferenceEditorSchemaType;
};

export const useAddReference = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddReferenceRequest) =>
      client.post<App.ApplicationForms.Data.Responses.PersonData>(`applications/${application}/forms/references`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'references'] });
    },
  });
};
