import { useHttpClientContext } from '@/providers';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { useQuery } from '@tanstack/react-query';

export const useAmortisationCalculator = (data?: AmortisationCalculatorFormSchemaType) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useAmortisationCalculator', data],
    queryFn: () => client.get(`/calculators/amortisation-calculator`),
    enabled: !!data,
  });
};
