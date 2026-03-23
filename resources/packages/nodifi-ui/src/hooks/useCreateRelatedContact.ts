import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateRelatedContactSchemaType } from '../schemas';

export const useCreateRelatedContact = (guid: string) => {
  return useMutation({
    mutationFn: ({ ...data }: CreateRelatedContactSchemaType) =>
      clientApi.post<App.Crm.Deals.Data.Responses.RelatedContactData, CreateRelatedContactSchemaType>(
        `deals/${guid}/related-contacts`,
        data
      ),
  });
};
