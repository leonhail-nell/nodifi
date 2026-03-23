import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { WeightedAverageLeaseExpiryCalculatorFormSchemaType } from '../../schemas';

export const useEditWeightedAverageLeaseExpiryCalculator = () => {
  return useMutation({
    mutationFn: ({
      application,
      calculator,
      data,
    }: {
      application?: string;
      calculator: string;
      data?: WeightedAverageLeaseExpiryCalculatorFormSchemaType;
    }) =>
      clientApi.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data?.input?.selectedBusiness] : [],
      }),
  });
};
