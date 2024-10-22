import { EnablementIndividualApplicationType } from '@/constants';
import { useHttpClientContext } from '@/providers';
import { TypeOfNodifiEnumValuesApplicationType } from '@/types/enums';
import { useQuery } from '@tanstack/react-query';

export const useIndividualDetails = (
  application?: string,
  applicationType?: TypeOfNodifiEnumValuesApplicationType | null,
  options?: { useErrorBoundary?: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.IndividualDetailsData[]>({
    queryKey: ['applications', application, 'enablement', 'individual-details'],
    queryFn: () => client.get(`applications/${application}/enablement/individual-details`),
    refetchInterval: 20000,
    enabled: !!application && !!applicationType && EnablementIndividualApplicationType.includes(applicationType),
    ...options,
  });
};
