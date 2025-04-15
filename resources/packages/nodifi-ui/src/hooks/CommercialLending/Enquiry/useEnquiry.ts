import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { transformEnquiryResponse } from '../../../utils';

export const useEnquiry = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'enquiry'],
    queryFn: (): Promise<App.ApplicationForms.Enquiry.Data.Responses.EnquiryData> =>
      client.get(`applications/${application}/forms/enquiry`),
    enabled: !!application,
    select: (data) => transformEnquiryResponse(data),
  });
};
