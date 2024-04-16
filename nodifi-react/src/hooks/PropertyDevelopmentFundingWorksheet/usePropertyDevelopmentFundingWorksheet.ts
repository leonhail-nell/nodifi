import { PropertyDevelopmentFundingWorksheetSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

/**
 * Transforms and filters a list of property objects. Each object in the input array is first mapped to a new object
 * that includes the original properties plus an 'index' property indicating its position in the array.
 * The resulting array is then filtered to include only those objects that have non-empty 'typeOfProperty',
 * 'unitValue', and 'units' properties. If the input array 'properties' is null or undefined, or if no objects
 * meet the filtering criteria, an empty array is returned.
 *
 * @param {Array} properties - An optional array of objects representing properties.
 * @returns {Array} An array of transformed and filtered property objects, or an empty array if input is null/undefined or no valid items exist.
 */
export const mapWithIndexAndFilterInvalidRows = (
  properties?: PropertyDevelopmentFundingWorksheetSchemaType['properties']
) =>
  properties
    ?.map((item, index) => ({
      ...item,
      index: index,
    }))
    ?.filter((item) => item.typeOfProperty && item.unitValue && item.units) ?? [];

export const usePropertyDevelopmentFundingWorksheet = (data?: {
  input: PropertyDevelopmentFundingWorksheetSchemaType;
}) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.PropertyDevelopmentFundingWorksheet.Data.Output>({
    queryKey: ['getPropertyDevelopmentFundingWorksheet', data?.input],
    queryFn: () => {
      return client.post('calculators/property-development-funding-worksheet', {
        ...data?.input,
        properties: {
          ...mapWithIndexAndFilterInvalidRows(data?.input?.properties),
        },
      });
    },
    keepPreviousData: true,
    enabled:
      (data?.input?.calculatorName !== '' || data?.input?.businessId !== '') &&
      mapWithIndexAndFilterInvalidRows(data?.input?.properties).length > 0,
  });
};
