import { useHttpClientContext } from '@/providers';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { useQuery } from '@tanstack/react-query';

const transformRequest = ({ input }: GetAmortisationCalculatorResponse): AmortisationCalculatorFormSchemaType => {
  return {
    ...input,
    estimatedSettlementDate: new Date(input.estimatedSettlementDate),
  };
};

export type GetAmortisationCalculatorResponse = {
  input: App.Calculators.StructuredPayments.Data.AmortisationFormData;
};

export const useGetAmortisationCalculator = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useGetAmortisationCalculator', application],
    queryFn: () => client.get<GetAmortisationCalculatorResponse>(`/calculators/${application}/structured-payments`),
    enabled: !!application,
    select: transformRequest,
  });
};
