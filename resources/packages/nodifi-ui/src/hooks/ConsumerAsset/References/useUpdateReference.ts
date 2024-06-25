import { useHttpClientContext } from '@/providers';
import { ReferenceEditorSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useReferences'] });
      queryClient.invalidateQueries({ queryKey: ['useReference'] });
    },
  });
};
