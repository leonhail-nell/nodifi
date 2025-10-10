import { clientApi } from '@nodifi/client-api';
import { transformEnquiryResponse } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';

export const useEnquiry = (application?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'enquiry'],
    queryFn: (): Promise<App.ApplicationForms.Enquiry.Data.Responses.EnquiryData> =>
      clientApi.get(`applications/${application}/forms/enquiry`),
    enabled: !!application,
    select: (data) => transformEnquiryResponse(data),
  });
};
