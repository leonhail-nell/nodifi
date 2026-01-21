import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface UseGetDuplicateOrganisationsProps {
  abn?: string;
  acn?: string;
  legalName?: string;
  businessName?: string;
}

export const useGetDuplicateOrganisations = ({
  abn,
  acn,
  legalName,
  businessName,
}: UseGetDuplicateOrganisationsProps) => {
  return useQuery<App.Crm.Organisations.Data.Responses.DuplicateData[]>({
    queryKey: ['organisations', 'duplicates', abn, acn, legalName, businessName],
    queryFn: () => clientApi.get('organisations/duplicates', { abn, acn, legalName, businessName }),
    enabled: !!legalName || !!businessName || !!abn || !!acn,
  });
};
