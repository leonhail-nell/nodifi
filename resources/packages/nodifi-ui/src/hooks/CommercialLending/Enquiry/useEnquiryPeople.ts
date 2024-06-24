import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useEnquiryPeople = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Data.Responses.PersonData[]>({
    queryKey: ['useEnquiryPeople', application],
    queryFn: () => client.get(`applications/${application}/forms/enquiry/people`),
  });
};
