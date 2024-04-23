import { CommercialEntitySchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useAddPrimaryEntity = (application?: string) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['addPrimaryEntity'],
    mutationFn: (data: CommercialEntitySchemaType) =>
      client.post<App.ApplicationForms.Data.Responses.BusinessData, CommercialEntitySchemaType>(
        `applications/${application}/forms/enquiry/business/`,
        data
      ),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['getEnquiry'] }),
  });
};
