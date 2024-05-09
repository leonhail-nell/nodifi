import { useHttpClientContext } from '@/providers';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '@/schemas';
import { useMutation } from '@tanstack/react-query';

export const usePropertyDevelopmentFundingWorksheetExport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['usePropertyDevelopmentFundingWorksheetExport'],
    mutationFn: (formData: PropertyDevelopmentFundingWorksheetSchemaType) =>
      client.post<string, PropertyDevelopmentFundingWorksheetSchemaType>(
        `calculators/property-development-funding-worksheet/download`,
        formData,
        {
          responseType: 'blob',
        }
      ),
  });
};
