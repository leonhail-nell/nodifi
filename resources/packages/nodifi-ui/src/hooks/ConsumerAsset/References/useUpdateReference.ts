import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { ReferenceEditorSchemaType } from '../../../schemas';

type UpdateReferenceRequest = {
  application: string;
  reference: string;
  data: ReferenceEditorSchemaType;
};

export const useUpdateReference = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, reference, data }: UpdateReferenceRequest) =>
      client.patch<App.ApplicationForms.Data.Responses.PersonData>(
        `applications/${application}/forms/references/${reference}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'references'] });
    },
  });
};
