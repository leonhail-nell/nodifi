import { useQuery } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { useHttpClientContext } from '../../providers';

export const useValidatePrivacyAndCreditGuide = (application?: string, person?: string | null) => {
  const { client } = useHttpClientContext();

  return useQuery<unknown, AxiosError<{ errors: Record<string, string[]> }>>({
    queryKey: ['applications', application, 'enablement', 'privacy-credit-guide', person],
    queryFn: () => client.get(`applications/${application}/enablement/privacy-credit-guide/${person}/validate`),
    enabled: !!application && !!person,
  });
};
