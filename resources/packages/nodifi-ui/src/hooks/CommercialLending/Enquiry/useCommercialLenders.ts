import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useCommercialLenders = () => {
  return useQuery<App.ApplicationForms.Enquiry.Data.Responses.CommercialLenderData[]>({
    queryKey: ['commercial-lenders'],
    queryFn: () => clientApi.get('/commercial-lenders'),
  });
};
