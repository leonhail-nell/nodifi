import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface UseGetDuplicateIndividualsProps {
  firstName?: string;
  lastName?: string;
  phone?: string;
  email?: string;
}

export const useGetDuplicateIndividuals = (
  { firstName, lastName, phone, email }: UseGetDuplicateIndividualsProps,
  options?: { enabled: boolean; throwOnError?: boolean }
) => {
  return useQuery<App.Crm.Individuals.Data.Responses.DuplicateData[]>({
    queryKey: ['individuals', 'duplicates', firstName, lastName, phone, email],
    queryFn: () =>
      clientApi.get('individuals/duplicates', {
        firstName,
        lastName,
        phone,
        email,
      }),
    throwOnError: false,
    ...options,
  });
};
