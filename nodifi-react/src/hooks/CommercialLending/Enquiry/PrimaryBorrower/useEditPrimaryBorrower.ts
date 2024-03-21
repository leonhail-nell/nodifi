import { CommercialEntitySchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useEditPrimaryBorrower = (application?: string) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['addKeyContact'],
    mutationFn: (data: CommercialEntitySchemaType) =>
      client.patch<App.ApplicationForms.Data.Responses.BusinessData, CommercialEntitySchemaType>(
        `applications/${application}/forms/enquiry/business/${data.id}`,
        data
      ),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['getEnquiry'] }),
  });
};
