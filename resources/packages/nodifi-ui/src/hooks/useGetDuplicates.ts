import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface UseGetDuplicatesProps {
  firstName: string;
  lastName: string;
  phone?: string;
  email?: string;
}

export const useGetDuplicates = ({ firstName, lastName, phone, email }: UseGetDuplicatesProps) => {
  return useQuery<App.Crm.Individuals.Data.Responses.DuplicateData[]>({
    queryKey: ['individuals', 'duplicates', firstName, lastName, phone, email],
    queryFn: () =>
      clientApi.get('individuals/duplicates', {
        firstName,
        lastName,
        phone,
        email,
      }),
    enabled: !!firstName && !!lastName,
  });
};
