import {
  weightedAverageLeaseExpiryCalculatorFormSchema,
  type WeightedAverageLeaseExpiryCalculatorFormSchemaType,
} from '@/components/WeightedAverageLeaseExpiry';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  useCreateWeightedAverageLeaseExpiryCalculator,
  useEditWeightedAverageLeaseExpiryCalculator,
  useGetWeightedAverageLeaseExpiryCalculator,
} from './';

export const useWeightedAverageLeaseExpiryForm = () => {
  const { application, calculator } = useParams();
  const { data, isSuccess } = useGetWeightedAverageLeaseExpiryCalculator(application, calculator);
  const { mutate: createWeightedAverageLeaseExpiryMutation } = useCreateWeightedAverageLeaseExpiryCalculator();
  const { mutate: editWeightedAverageLeaseExpiryMutation } = useEditWeightedAverageLeaseExpiryCalculator();
  const navigate = useNavigate();

  const methods = useForm<WeightedAverageLeaseExpiryCalculatorFormSchemaType>({
    resolver: zodResolver(weightedAverageLeaseExpiryCalculatorFormSchema),
    defaultValues: {
      type: CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry,
      parties: [],
      input: {
        selectedBusiness: undefined,
        name: '',
        description: '',
        leases: [{ address: '', lettableArea: '', annualRent: '', remainingTerm: '' }],
      },
    },
    ...(isSuccess && data
      ? {
          values: {
            ...data,
            type: CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry,
            parties: data?.parties || [],
          },
        }
      : {}),
    mode: 'onChange',
  });

  const { handleSubmit } = methods;

  const store = useCallback(
    () =>
      handleSubmit((data) => {
        calculator
          ? editWeightedAverageLeaseExpiryMutation(
              { application, calculator, data },
              { onSuccess: () => navigate('../../../') }
            )
          : createWeightedAverageLeaseExpiryMutation({ application, data }, { onSuccess: () => navigate('../../../') });
      })(),
    [
      application,
      calculator,
      createWeightedAverageLeaseExpiryMutation,
      editWeightedAverageLeaseExpiryMutation,
      handleSubmit,
      navigate,
    ]
  );

  return { methods, store };
};
