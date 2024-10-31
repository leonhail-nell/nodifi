import { useHttpClientContext } from '@/providers';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { GetAmortisationCalculatorResponse } from './';

type StoreAmortisationCalculatorRequest = {
  application: string;
  calculator?: string;
  type: Extract<TypeOfCalculatorsEnumsCalculatorType, 'Amortisation Calculator'>;
  input: AmortisationCalculatorFormSchemaType;
};

export const useStoreAmortisationCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, calculator, type, input }: StoreAmortisationCalculatorRequest) =>
      client.put<StoreAmortisationCalculatorRequest>(
        `calculators/${application}/structured-payments/${calculator ?? 'for-loan'}`,
        {
          type,
          input,
        }
      ),
    onMutate: async (data) => {
      if (data.calculator) {
        queryClient.invalidateQueries({
          queryKey: ['applications', data.application, 'enablement', 'quotes'],
        });
      }

      await queryClient.cancelQueries({
        queryKey: ['useGetAmortisationCalculator', data.application, data.calculator],
      });

      const cacheData = queryClient.getQueryData<GetAmortisationCalculatorResponse>([
        'useGetAmortisationCalculator',
        data.application,
        data.calculator,
      ]);

      queryClient.setQueryData(['useGetAmortisationCalculator', data.application, data.calculator], {
        ...cacheData,
        input: {
          ...data.input,
          lender: {
            slug: data.input.lender ?? null,
          },
        },
      });

      return { previous: cacheData, new: data };
    },
  });
};
