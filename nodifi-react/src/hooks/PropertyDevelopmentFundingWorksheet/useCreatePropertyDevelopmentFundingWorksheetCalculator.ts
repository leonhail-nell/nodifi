import { PropertyDevelopmentFundingWorksheetCalculatorFormSchemaType, mapWithIndexAndFilterInvalidRows } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useCreatePropertyDevelopmentFundingWorksheetCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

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
        parties: data?.input?.selectedBusiness ? [data?.input?.selectedBusiness] : [],
        input: {
          ...data?.input,
          properties: [...mapWithIndexAndFilterInvalidRows(data?.input?.properties)],
        },
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useFeasibility'] });
      queryClient.invalidateQueries({ queryKey: ['getCalculators'] });
    },
  });
};
