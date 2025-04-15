import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';
import { ServiceabilityCalculatorRequest } from '../types';

export const useServiceabilityCalculator = (form: ServiceabilityCalculatorRequest, hasChange: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.ServicingCalculator.LenderData[]>({
    queryKey: ['servicing-calculator', form],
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
