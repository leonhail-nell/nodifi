import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const usePrimaryIndividual = (
  application: string,
  primaryIndividual?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'enquiry', 'individual', primaryIndividual],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.PersonData> =>
      clientApi.get(`applications/${application}/forms/enquiry/individual/${primaryIndividual}`),
    enabled: !!primaryIndividual,
    ...options,
  });
};
