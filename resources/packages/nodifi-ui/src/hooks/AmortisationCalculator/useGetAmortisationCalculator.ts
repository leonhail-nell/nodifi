import { useHttpClientContext } from '@/providers';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { useQuery } from '@tanstack/react-query';

const transformRequest = ({
  input,
  output,
}: GetAmortisationCalculatorResponse): AmortisationCalculatorFormSchemaType & {
  results: App.Calculators.StructuredPayments.Data.Output;
} => {
  return {
    ...input,
    results: output,
    estimatedSettlementDate: new Date(input.estimatedSettlementDate),
  };
};

export type GetAmortisationCalculatorResponse = {
  input: App.Calculators.StructuredPayments.Data.AmortisationFormData;
  output: App.Calculators.StructuredPayments.Data.Output;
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
