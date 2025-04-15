import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '../../schemas';
import { BaseCalculatorInput } from '../../types';

export const transformWeightAverageLeaseExpiryCalculator = (
  data: App.Calculators.Data.CalculatorData & {
    input: BaseCalculatorInput & App.Calculators.WALE.Data.Input;
  }
): WeightedAverageLeaseExpiryCalculatorFormSchemaType => {
  return {
    type: CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry,
    parties: data.parties || [],
    input: {
      selectedBusiness: data.parties?.at(0),
      name: data.input.name || '',
      description: data.input.description || '',
      leases:
        data.input?.leases?.map((lease) => ({
          address: lease.address || '',
          lettableArea: lease.lettableArea || '',
          annualRent: lease?.annualRent?.value || '',
          remainingTerm: lease.remainingTerm || '',
        })) || [],
    },
  };
};

export const useGetWeightedAverageLeaseExpiryCalculator = (application?: string, calculator?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'calculators', calculator],
    queryFn: (): Promise<
      App.Calculators.Data.CalculatorData & {
        input: BaseCalculatorInput & App.Calculators.WALE.Data.Input;
      }
    > => client.get(`applications/${application}/forms/calculators/${calculator}`),
    enabled: !!application && !!calculator,
    select: transformWeightAverageLeaseExpiryCalculator,
  });
};
