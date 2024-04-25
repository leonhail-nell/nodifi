import { PropertyDevelopmentFundingWorksheetSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export const usePropertyDevelopmentFundingWorksheetExport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['generatePropertyDevelopmentFundingWorksheetPdf'],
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
