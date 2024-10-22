import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useCommercialLenders = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Enquiry.Data.Responses.CommercialLenderData[]>({
    queryKey: ['commercial-lenders'],
    queryFn: () => client.get('/commercial-lenders'),
  });
};
