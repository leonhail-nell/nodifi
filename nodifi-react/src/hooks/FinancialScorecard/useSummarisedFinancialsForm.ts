import { Modal } from '@/constants';
import { CalculatorsEnumsAggregationMethod, CalculatorsEnumsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import { useModal } from '../common';
import { useCreateFinancialScorecardCalculator } from './useCreateFinancialScorecardCalculator';

export const summarisedFinancialsSchema = z.object({
  method: z.enum([CalculatorsEnumsAggregationMethod.Automatic, CalculatorsEnumsAggregationMethod.Manual]),
  businesses: z.array(
    z.object({
      id: z.string(),
      entityType: z.object({ id: z.string(), name: z.string() }).nullable(),
      financialScorecardId: z.string(),
    })
  ),
});

export type SummarisedFinancialsSchemaType = z.infer<typeof summarisedFinancialsSchema>;

export const transformToScorecardData = (data?: SummarisedFinancialsSchemaType) => {
  return {
    type: CalculatorsEnumsCalculatorType.FinancialScorecard,
    parties: [],
    aggregationMethod: data?.method ?? CalculatorsEnumsAggregationMethod.Automatic,
    aggregateChildren: data?.businesses.map((business) => business.financialScorecardId),
    input: null,
  };
};

export const useSummarisedFinancialsForm = () => {
  const { application } = useParams();
  const { mutate: createCalculatorMutation } = useCreateFinancialScorecardCalculator();
  const [, close] = useModal(Modal.ConfigureSummarisedFinancials);

  const navigate = useNavigate();

  const methods = useForm<SummarisedFinancialsSchemaType>({
    resolver: zodResolver(summarisedFinancialsSchema),
    defaultValues: {
      method: CalculatorsEnumsAggregationMethod.Automatic,
      businesses: [],
    },
  });

  const { handleSubmit } = methods;

  const store = useCallback(
    () =>
      handleSubmit((data) => {
        createCalculatorMutation(
          { application, data: transformToScorecardData(data) },
          {
            onSuccess: () => {
              navigate('../consolidated-group');
              close();
            },
          }
        );
      })(),
    [application, createCalculatorMutation, handleSubmit, navigate, close]
  );

  return { methods, store };
};
