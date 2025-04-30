import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useEnquiryPeople = (application?: string) => {
  return useQuery<App.ApplicationForms.Data.Responses.PersonData[]>({
    queryKey: ['applications', application, 'forms', 'enquiry', 'people'],
    queryFn: () => clientApi.get(`applications/${application}/forms/enquiry/people`),
  });
};
