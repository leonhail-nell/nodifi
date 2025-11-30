import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useCommercialEntities = (application?: string) => {
  return useQuery<App.ApplicationForms.Enquiry.Data.Responses.PrimaryBorrowerData[]>({
    queryKey: ['applications', application, 'forms', 'enquiry', 'commercial-entities'],
    queryFn: () => clientApi.get(`applications/${application}/forms/enquiry/commercial-entities`),
  });
};
