import { PropertyDevelopmentFundingWorksheetSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const usePropertyDevelopmentFundingWorksheet = (data?: PropertyDevelopmentFundingWorksheetSchemaType) => {
  const { client } = useHttpClientContext();

  const mapWithIndexAndFilterInvalidRows = (properties?: PropertyDevelopmentFundingWorksheetSchemaType['properties']) =>
    properties
      ?.map((item, index) => ({
        ...item,
        index: index,
      }))
      ?.filter((item) => item.typeOfProperty && item.unitValue && item.units) ?? [];

  return useQuery<App.Calculators.PropertyDevelopmentFundingWorksheet.Data.Output>({
    queryKey: ['getPropertyDevelopmentFundingWorksheet', data],
    queryFn: () => {
      return client.post('calculators/property-development-funding-worksheet', {
        ...data,
        properties: {
          ...mapWithIndexAndFilterInvalidRows(data?.properties),
        },
      });
    },
    keepPreviousData: true,
    enabled:
      (data?.calculatorName !== '' || data?.businessId !== '') &&
      mapWithIndexAndFilterInvalidRows(data?.properties).length > 0,
  });
};
