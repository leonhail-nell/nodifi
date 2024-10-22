import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useEnquiryPeople = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.PersonData[]>({
    queryKey: ['applications', application, 'forms', 'enquiry', 'people'],
    queryFn: () => client.get(`applications/${application}/forms/enquiry/people`),
  });
};
