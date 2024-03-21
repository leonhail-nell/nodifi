import { EnquiryFormSchemaType } from '@/pages';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export const useUpdateEnquiry = (application?: string) => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['updateEnquiry'],
    mutationFn: (data: Partial<EnquiryFormSchemaType>) =>
      client.patch<App.ApplicationForms.Enquiry.Data.Responses.EnquiryData, Partial<EnquiryFormSchemaType>>(
        `applications/${application}/forms/enquiry`,
        data
      ),
  });
};
