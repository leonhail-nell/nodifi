import { useHttpClientContext } from '@/providers';
import { transformKeyContactDataResponse } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useKeyContact = (application?: string, keyContact?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['getKeyContact', application, keyContact],
    queryFn: (): Promise<App.ApplicationForms.Enquiry.Data.Responses.KeyContactData> =>
      client.get(`applications/${application}/forms/enquiry/key-contacts/${keyContact}`),
    enabled: !!application,
    select: (data) => transformKeyContactDataResponse(data),
  });
};
