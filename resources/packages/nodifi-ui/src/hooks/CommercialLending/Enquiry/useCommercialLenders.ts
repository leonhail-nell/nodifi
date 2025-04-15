import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useCommercialLenders = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Enquiry.Data.Responses.CommercialLenderData[]>({
    queryKey: ['commercial-lenders'],
    queryFn: () => client.get('/commercial-lenders'),
  });
};
