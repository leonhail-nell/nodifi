import { useHttpClientContext } from '@/providers';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { GetAmortisationCalculatorResponse } from './useGetAmortisationCalculator';

type StoreAmortisationCalculatorRequest = {
  application: string;
  type: Extract<TypeOfCalculatorsEnumsCalculatorType, 'Amortisation Calculator'>;
  input: AmortisationCalculatorFormSchemaType;
};

export const useStoreAmortisationCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, type, input }: StoreAmortisationCalculatorRequest) =>
      client.put<StoreAmortisationCalculatorRequest>(`calculators/${application}/structured-payments`, {
        type,
        input,
      }),
    onMutate: async (data) => {
      await queryClient.cancelQueries({ queryKey: ['useGetAmortisationCalculator'] });

      const cacheData = queryClient.getQueryData<GetAmortisationCalculatorResponse>(['useGetAmortisationCalculator']);

      queryClient.setQueryData(['useGetAmortisationCalculator'], {
        ...cacheData,
        input: data.input,
      });

      return { previous: cacheData, new: data };
    },
  });
};
