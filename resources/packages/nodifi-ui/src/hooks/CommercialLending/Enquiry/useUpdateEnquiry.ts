import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EnquiryFormSchemaType } from '../../../schemas';

type useUpdateEnquiryProps = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useUpdateEnquiry = ({ onSuccess, onError }: useUpdateEnquiryProps = {}) => {
  return useMutation({
    mutationKey: ['updateEnquiry'],
    mutationFn: ({ application, data }: { application?: string; data: Partial<EnquiryFormSchemaType> }) =>
      clientApi.patch<App.ApplicationForms.Enquiry.Data.Responses.EnquiryData, Partial<EnquiryFormSchemaType>>(
        `applications/${application}/forms/enquiry`,
        data
      ),
    onSuccess: () => {
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
