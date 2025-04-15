import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { transformKeyContactDataResponse } from '../../../utils';

export const useKeyContact = (application?: string, keyContact?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'enquiry', 'key-contacts', keyContact],
    queryFn: (): Promise<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData> =>
      client.get(`applications/${application}/forms/enquiry/key-contacts/${keyContact}`),
    enabled: !!application,
    select: (data) => transformKeyContactDataResponse(data),
    ...options,
  });
};
