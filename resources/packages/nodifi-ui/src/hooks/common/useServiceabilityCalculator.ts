import { ServiceabilityCalculatorRequest } from '@/features';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useServiceabilityCalculator = (form: ServiceabilityCalculatorRequest, hasChange: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.ServicingCalculator.LenderData[]>({
    queryKey: ['ServiceabilityCalculator', form],
    queryFn: () =>
      client.post('servicing-calculator', {
        ...form,
        applicants: parseInt(form.applicants || '1'),
        dependant_count: parseInt(form.dependant_count || '0'),
        general_living_declared:
          parseInt(form.general_living_declared || '0') > 0 ? form.general_living_declared : undefined,
      }),
    enabled: hasChange,
  });
};
