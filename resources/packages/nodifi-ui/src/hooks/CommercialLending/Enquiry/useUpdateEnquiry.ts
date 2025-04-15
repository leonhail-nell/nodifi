import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EnquiryFormSchemaType } from '../../../schemas';

type useUpdateEnquiryProps = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useUpdateEnquiry = ({ onSuccess, onError }: useUpdateEnquiryProps = {}) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['updateEnquiry'],
    mutationFn: ({ application, data }: { application?: string; data: Partial<EnquiryFormSchemaType> }) =>
      client.patch<App.ApplicationForms.Enquiry.Data.Responses.EnquiryData, Partial<EnquiryFormSchemaType>>(
        `applications/${application}/forms/enquiry`,
        data
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'enquiry'] });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
