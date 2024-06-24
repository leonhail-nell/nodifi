import { useHttpClientContext } from '@/providers';
import { EnquiryFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useUpdateEnquiry = (application?: string) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['updateEnquiry'],
    mutationFn: (data: Partial<EnquiryFormSchemaType>) =>
      client.patch<App.ApplicationForms.Enquiry.Data.Responses.EnquiryData, Partial<EnquiryFormSchemaType>>(
        `applications/${application}/forms/enquiry`,
        data
      ),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['getEnquiry'] }),
  });
};
