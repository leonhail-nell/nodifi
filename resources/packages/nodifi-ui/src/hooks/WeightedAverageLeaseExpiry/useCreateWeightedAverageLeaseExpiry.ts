import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '../../schemas';

export const useCreateWeightedAverageLeaseExpiryCalculator = () => {
  return useMutation({
    mutationFn: ({
      application,
      data,
    }: {
      application?: string;
      data?: WeightedAverageLeaseExpiryCalculatorFormSchemaType;
    }) =>
      clientApi.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data?.input?.selectedBusiness] : [],
      }),
  });
};
