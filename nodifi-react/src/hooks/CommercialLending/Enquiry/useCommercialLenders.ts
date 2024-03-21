import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useCommercialLenders = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Enquiry.Data.Responses.CommercialLenderData[]>({
    queryKey: ['getCommercialLenders'],
    queryFn: () => client.get('/commercial-lenders'),
  });
};
