import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditEnquiryDetailsSchemaType } from '../schemas';

interface UseUpdateEnquirySummaryProps {
  onSuccess?: () => void;
  onError?: () => void;
}

export const useUpdateEnquirySummary = ({ onSuccess, onError }: UseUpdateEnquirySummaryProps = {}) => {
  return useMutation({
    mutationKey: ['updateDealEnquirySummary'],
    mutationFn: ({ application, data }: { application: string; data: Partial<EditEnquiryDetailsSchemaType> }) =>
      clientApi.patch<App.Crm.Deals.Data.Responses.EnquirySummaryData, Partial<EditEnquiryDetailsSchemaType>>(
        `deals/${application}/enquiry-summary`,
        data
      ),
    onSuccess: () => {
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
