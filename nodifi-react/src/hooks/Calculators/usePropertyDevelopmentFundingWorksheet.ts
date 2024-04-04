import { PropertyDevelopmentFundingWorksheetSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const usePropertyDevelopmentFundingWorksheet = (data?: PropertyDevelopmentFundingWorksheetSchemaType) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.PropertyDevelopmentFundingWorksheet.Data.Responses.Output>({
    queryKey: ['getPropertyDevelopmentFundingWorksheet', data],
    queryFn: () => {
      return client.post('calculators/property-development-funding-worksheet', data);
    },
    keepPreviousData: true,
  });
};
