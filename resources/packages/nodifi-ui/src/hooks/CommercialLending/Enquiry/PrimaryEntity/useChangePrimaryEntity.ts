import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useChangePrimaryEntity = (application?: string) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['changePrimaryEntity'],
    mutationFn: (id: string) =>
      client.patch<App.ApplicationForms.Data.Responses.BusinessData, string>(
        `applications/${application}/forms/enquiry/business/${id}/make-primary`
      ),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['getApplication'] });
      queryClient.invalidateQueries({ queryKey: ['getCommercialEntities'] });
      queryClient.invalidateQueries({ queryKey: ['getEnquiry'] });
    },
  });
};
