import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { mapWithIndexAndFilterInvalidRows } from './usePropertyDevelopmentFundingWorksheet';
import { PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType } from './usePropertyDevelopmentFundingWorksheetForm';

export const useCreatePropertyDevelopmentFundingWorksheetCalculator = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({
      application,
      data,
    }: {
      application?: string;
      data?: PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType;
    }) =>
      client.post(`applications/${application}/forms/calculators`, {
        ...data,
        input: {
          ...data?.input,
          properties: [...mapWithIndexAndFilterInvalidRows(data?.input?.properties)],
        },
        people: data?.people.map((person) => person.id),
        businesses: [...(data?.businesses.map((business) => business.id) ?? []), data?.input?.businessId],
      }),
  });
};
