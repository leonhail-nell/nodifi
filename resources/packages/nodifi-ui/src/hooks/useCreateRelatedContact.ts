import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateRelatedContactSchemaType } from '../schemas';

export const useCreateRelatedContact = (guid: string) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ ...data }: CreateRelatedContactSchemaType) =>
      clientApi.post<App.Crm.Deals.Data.Responses.RelatedContactData, CreateRelatedContactSchemaType>(
        `deals/${guid}/related-contacts`,
        data
      ),
    onSuccess: () => {
      // Invalidate relevant queries to refetch data
      queryClient.invalidateQueries({ queryKey: ['deals', guid, 'enquiry-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', guid, 'opportunity-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', guid, 'deal-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', guid, 'related-contacts', 'search'] });
    },
  });
};
