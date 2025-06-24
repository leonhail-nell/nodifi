import { zodResolver } from '@hookform/resolvers/zod';
import {
  CalculatorsEnumsAggregationMethod,
  CalculatorsEnumsCalculatorType,
  CalculatorsFinancialScorecardsEnumsPeriodType,
} from '@nodifi/types';
import { getYear } from 'date-fns';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { z } from 'zod';
import { NumberOfPeriodsOptions } from '../../constants';
import { useNotifications } from '../../providers';
import { CollectedPeriodsType, financialScorecardFormSchema, partySchema } from '../../schemas';
import { transformPeriodResponseData } from '../../utils';
import { useBusiness } from '../CommercialLending/Discovery/useBusiness';
import { useRoleTree } from '../CommercialLending/Discovery/useRoleTree';
import { useNode } from '../useNode';
import { useCreateFinancialScorecardCalculator } from './useCreateFinancialScorecardCalculator';
import { useEditFinancialScorecardCalculator } from './useEditFinancialScorecardCalculator';
import { useGetFinancialScorecardCalculator } from './useGetFinancialScorecardCalculator';

export const financialScorecardCalculatorSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.FinancialScorecard),
  parties: z.array(partySchema),
  input: financialScorecardFormSchema.optional().nullable(),
  aggregationMethod: z
    .enum([CalculatorsEnumsAggregationMethod.Automatic, CalculatorsEnumsAggregationMethod.Manual])
    .nullable(),
});

export type FinancialScorecardCalculatorSchemaType = z.infer<typeof financialScorecardCalculatorSchema>;

export const useFinancialScorecardForm = () => {
  const { application, node: nodeId } = useParams();
  const { addNotification } = useNotifications();
  const { data: roleTree } = useRoleTree(application);
  const { data: node } = useNode(application, nodeId);
  const { data: business } = useBusiness(application, node?.entity.id);
  const { data, isSuccess, isLoading } = useGetFinancialScorecardCalculator(
    application,
    nodeId ? business?.financialScorecardId : roleTree?.financialScorecardId
  );
  const { mutate: createCalculatorMutation } = useCreateFinancialScorecardCalculator();
  const { mutate: editCalculatorMutation } = useEditFinancialScorecardCalculator();

  const collectedPeriods: CollectedPeriodsType = {};

  if (isSuccess && data) {
    Object.values(data?.input?.collectedPeriods ?? {})?.forEach((period) => {
      collectedPeriods[period.year] = transformPeriodResponseData(period);
    });
  }

  const methods = useForm<FinancialScorecardCalculatorSchemaType>({
    resolver: zodResolver(financialScorecardCalculatorSchema),
    defaultValues: {
      type: CalculatorsEnumsCalculatorType.FinancialScorecard,
      aggregationMethod: CalculatorsEnumsAggregationMethod.Automatic,
      parties: [],
      input: {
        businessId: '',
        businessName: '',
        numberOfPeriods: NumberOfPeriodsOptions[0],
        periodType: CalculatorsFinancialScorecardsEnumsPeriodType.Financial,
        periods: [],
        collectedIncomeExpenseAdjustments: [],
        collectedPeriods: undefined,
        description: '',
        toYear: getYear(new Date()).toString(),
      },
    },
    ...(isSuccess && data
      ? {
          values: {
            type: CalculatorsEnumsCalculatorType.FinancialScorecard,
            parties: data?.parties || [],
            aggregationMethod: data?.aggregationMethod,
            input: {
              selectedBusiness:
                data?.parties?.at(0) ??
                (data?.isAggregable
                  ? { id: '', kind: { id: '', name: '' }, name: 'Consolidated Group', hasAssetsOrLiabilities: false }
                  : undefined),
              businessId: data?.parties?.at(0)?.id || data?.id,
              businessName: data?.parties?.at(0)?.name || '',
              collectedIncomeExpenseAdjustments: data.input.collectedIncomeExpenseAdjustments.map((adjustment) => ({
                ...adjustment,
                periods: adjustment.periods.map((period) => ({
                  year: period.year,
                  amount: period.amount.value,
                })),
              })),
              numberOfPeriods: data?.input?.numberOfPeriods || NumberOfPeriodsOptions[0],
              periodType: data?.input?.periodType || CalculatorsFinancialScorecardsEnumsPeriodType.Financial,
              periods: data?.input?.periods?.map((period) => transformPeriodResponseData(period)) || [],
              collectedPeriods: collectedPeriods,
              description: data?.input?.description,
              toYear: data?.input?.toYear || getYear(new Date()).toString(),
            },
          },
        }
      : {}),
    mode: 'onChange',
  });

  const { handleSubmit } = methods;

  const store = useCallback(
    () =>
      handleSubmit(
        (data) =>
          business?.financialScorecardId || roleTree?.financialScorecardId
            ? editCalculatorMutation(
                { application, calculator: business?.financialScorecardId ?? roleTree?.financialScorecardId, data },
                {
                  onSuccess: () =>
                    addNotification({
                      title: 'Saved Successfully',
                      severity: 'success',
                    }),
                }
              )
            : createCalculatorMutation(
                { application, data },
                {
                  onSuccess: () =>
                    addNotification({
                      title: 'Saved Successfully',
                      severity: 'success',
                    }),
                }
              ),
        (errors) => console.error('Form errors:', errors)
      )(),
    [application, business, roleTree, editCalculatorMutation, createCalculatorMutation, handleSubmit, addNotification]
  );

  return { methods, store, isLoading };
};
