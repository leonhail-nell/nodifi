import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditEnquiryDetailsSchemaType } from '../schemas';

interface UseUpdateEnquirySummaryProps {
  onSuccess?: () => void;
  onError?: () => void;
}

export const useUpdateEnquirySummary = ({ onSuccess, onError }: UseUpdateEnquirySummaryProps = {}) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['updateDealEnquirySummary'],
    mutationFn: ({ application, data }: { application: string; data: Partial<EditEnquiryDetailsSchemaType> }) =>
      clientApi.patch<App.Crm.Deals.Data.Responses.EnquirySummaryData, Partial<EditEnquiryDetailsSchemaType>>(
        `deals/${application}/enquiry-summary`,
        data
      ),
    onSuccess: (_, { application }) => {
      // Invalidate relevant queries to refetch data
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'enquiry-summary'] });
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'details'] });
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
