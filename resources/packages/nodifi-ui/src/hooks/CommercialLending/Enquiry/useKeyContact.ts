import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { transformKeyContactDataResponse } from '../../../utils';

export const useKeyContact = (application?: string, keyContact?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'enquiry', 'key-contacts', keyContact],
    queryFn: (): Promise<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData> =>
      clientApi.get(`applications/${application}/forms/enquiry/key-contacts/${keyContact}`),
    enabled: !!application,
    select: (data) => transformKeyContactDataResponse(data),
    ...options,
  });
};
