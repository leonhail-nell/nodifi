import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const usePrimaryIndividual = (
  application: string,
  primaryIndividual?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'enquiry', 'individual', primaryIndividual],
    queryFn: (): Promise<App.ApplicationForms.Enquiry.Data.Responses.PersonalDetailsData> =>
      clientApi.get(`applications/${application}/forms/enquiry/individual`),
    enabled: !!primaryIndividual,
    select: (data) => {
      return {
        ...data,
        address: {
          placeId: data.address?.id || undefined,
          state: data.address?.state?.toString() || '',
          streetNumber: data.address?.streetNumber || '',
          streetName: data.address?.streetName || '',
          streetType: data.address?.streetType || '',
          suburb: data.address?.suburb || '',
          postcode: data.address?.postcode || '',
          fullAddress: data.address?.fullAddress || undefined,
        },
      };
    },
    ...options,
  });
};
