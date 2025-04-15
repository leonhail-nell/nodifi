import { zodResolver } from '@hookform/resolvers/zod';
import { t } from '@nodifi/i18n';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  weightedAverageLeaseExpiryCalculatorFormSchema,
  type WeightedAverageLeaseExpiryCalculatorFormSchemaType,
} from '../../schemas';
import { useCreateWeightedAverageLeaseExpiryCalculator } from './useCreateWeightedAverageLeaseExpiry';
import { useEditWeightedAverageLeaseExpiryCalculator } from './useEditWeightedAverageLeaseExpiryCalculator';
import { useGetWeightedAverageLeaseExpiryCalculator } from './useGetWeightedAverageLeaseExpiryCalculator';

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

  const { handleSubmit, setError } = methods;

  const store = useCallback(
    () =>
      handleSubmit((data) => {
        if (!data.input.selectedBusiness) {
          setError(
            'input.selectedBusiness',
            { type: 'custom', message: t('common.required', { ns: 'fields', field: 'A business' }) },
            { shouldFocus: true }
          );
          return;
        }

        return calculator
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
      setError,
    ]
  );

  return { methods, store };
};
