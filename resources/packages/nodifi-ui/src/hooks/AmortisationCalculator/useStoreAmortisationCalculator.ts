import { clientApi } from '@nodifi/client-api';
import { TypeOfCalculatorsEnumsCalculatorType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';

type StoreAmortisationCalculatorRequest = {
  application: string;
  calculator?: string;
  type: Extract<TypeOfCalculatorsEnumsCalculatorType, 'Amortisation Calculator'>;
  input: AmortisationCalculatorFormSchemaType;
};

export const useStoreAmortisationCalculator = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, calculator, type, input }: StoreAmortisationCalculatorRequest) =>
      clientApi.put<StoreAmortisationCalculatorRequest>(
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

      queryClient.invalidateQueries({
        queryKey: ['calculators', data.application, 'structured-payments', data.calculator ?? 'for-loan'],
      });

      await queryClient.cancelQueries({
        queryKey: ['calculators', data.application, 'structured-payments', data.calculator ?? 'for-loan'],
      });
    },
  });
};
