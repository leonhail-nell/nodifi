import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EnquiryFormSchemaType } from '../../../schemas';

type useUpdateEnquiryProps = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useUpdateEnquiry = ({ onSuccess, onError }: useUpdateEnquiryProps = {}) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['updateEnquiry'],
    mutationFn: ({ application, data }: { application?: string; data: Partial<EnquiryFormSchemaType> }) =>
      clientApi.patch<App.ApplicationForms.Enquiry.Data.Responses.EnquiryData, Partial<EnquiryFormSchemaType>>(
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
