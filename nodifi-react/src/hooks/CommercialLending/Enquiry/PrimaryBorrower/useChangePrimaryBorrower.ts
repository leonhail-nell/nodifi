import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useChangePrimaryBorrower = (application?: string) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['changePrimaryBorrower'],
    mutationFn: (id: string) =>
      client.patch<App.ApplicationForms.Data.Responses.BusinessData, string>(
        `applications/${application}/forms/enquiry/business/${id}/make-primary`
      ),
    onSuccess: () =>
      Promise.all([
        queryClient.invalidateQueries({ queryKey: ['getEnquiry'] }),
        queryClient.invalidateQueries({ queryKey: ['getCommercialEntities'] }),
        queryClient.invalidateQueries({ queryKey: ['getApplication'] }),
      ]),
  });
};
