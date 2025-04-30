import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { ReferenceEditorSchemaType } from '../../../schemas';

type AddReferenceRequest = {
  application: string;
  data: ReferenceEditorSchemaType;
};

export const useAddReference = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: AddReferenceRequest) =>
      clientApi.post<App.ApplicationForms.Data.Responses.PersonData>(
        `applications/${application}/forms/references`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'references'] });
    },
  });
};
