import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { ReferenceEditorSchemaType } from '../../../schemas';

type AddReferenceRequest = {
  application: string;
  data: ReferenceEditorSchemaType;
};

export const useAddReference = () => {
  return useMutation({
    mutationFn: ({ application, data }: AddReferenceRequest) =>
      clientApi.post<App.ApplicationForms.Data.Responses.PersonData>(
        `applications/${application}/forms/references`,
        data
      ),
  });
};
