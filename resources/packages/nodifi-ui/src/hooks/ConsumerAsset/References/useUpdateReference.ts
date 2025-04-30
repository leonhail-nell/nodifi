import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { ReferenceEditorSchemaType } from '../../../schemas';

type UpdateReferenceRequest = {
  application: string;
  reference: string;
  data: ReferenceEditorSchemaType;
};

export const useUpdateReference = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, reference, data }: UpdateReferenceRequest) =>
      clientApi.patch<App.ApplicationForms.Data.Responses.PersonData>(
        `applications/${application}/forms/references/${reference}`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'references'] });
    },
  });
};
