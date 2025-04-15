import { useQuery } from '@tanstack/react-query';
import { fromApplicationProductType } from '../../constants';
import { useHttpClientContext } from '../../providers';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

const transformRequest = ({
  input,
  output,
}: GetAmortisationCalculatorResponse): AmortisationCalculatorFormSchemaType & {
  results: App.Calculators.StructuredPayments.Data.Output;
} => {
  return {
    ...input,
    financedFees: output.financedFees.value,
    upfrontFees: output.upfrontFees.value,
    type: fromApplicationProductType(input.type),
    lender: input.lender?.slug ?? null,
    otherLenderName: input.otherLenderName ?? '',
    results: output,
    estimatedSettlementDate: new Date(input.estimatedSettlementDate),
  };
};

export type GetAmortisationCalculatorResponse = {
  input: App.Calculators.StructuredPayments.Data.AmortisationFormData;
  output: App.Calculators.StructuredPayments.Data.Output;
};

export const useGetAmortisationCalculator = (application?: string, calculator?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['calculators', application, 'structured-payments', calculator ?? 'for-loan'],
    queryFn: () =>
      client.get<GetAmortisationCalculatorResponse>(
        `/calculators/${application}/structured-payments/${calculator ?? 'for-loan'}`
      ),
    enabled: !!application,
    select: transformRequest,
  });
};
