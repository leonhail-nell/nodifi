import { CommercialEntitySchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface EditBusinessParams {
  application?: string;
  business?: string;
  data: CommercialEntitySchemaType;
}

export const useEditPrimaryBorrower = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['updatePrimaryBorrower'],
    mutationFn: ({ application, business, data }: EditBusinessParams) =>
      client.patch<App.ApplicationForms.Data.Responses.BusinessData, CommercialEntitySchemaType>(
        `applications/${application}/forms/enquiry/business/${business}`,
        data
      ),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['getEnquiry'] }),
  });
};
