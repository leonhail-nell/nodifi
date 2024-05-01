import { Modal } from '@/constants';
import { CalculatorsEnumsAggregationMethod, CalculatorsEnumsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import { useRoleTree } from '../CommercialLending';
import { useModal } from '../common';
import { useCreateFinancialScorecardCalculator } from './useCreateFinancialScorecardCalculator';
import { useEditFinancialScorecardCalculator } from './useEditFinancialScorecardCalculator';
import { useGetFinancialScorecardCalculator } from './useGetFinancialScorecardCalculator';

export const summarisedFinancialsSchema = z.object({
  method: z.enum([CalculatorsEnumsAggregationMethod.Automatic, CalculatorsEnumsAggregationMethod.Manual]),
  businesses: z.string().optional().array(),
});

export type SummarisedFinancialsSchemaType = z.infer<typeof summarisedFinancialsSchema>;

export const transformToScorecardDataRequest = (data?: SummarisedFinancialsSchemaType) => {
  return {
    type: CalculatorsEnumsCalculatorType.FinancialScorecard,
    parties: [],
    aggregationMethod: data?.method ?? CalculatorsEnumsAggregationMethod.Automatic,
    aggregateChildren: data?.businesses,
  };
};

export const useSummarisedFinancialsForm = () => {
  const [, close] = useModal(Modal.ConfigureSummarisedFinancials);
  const { application } = useParams();
  const { data: roleTree } = useRoleTree(application);
  const { data, isSuccess } = useGetFinancialScorecardCalculator(application, roleTree?.financialScorecardId);
  const { mutate: createCalculatorMutation } = useCreateFinancialScorecardCalculator();
  const { mutate: editCalculatorMutation } = useEditFinancialScorecardCalculator();

  const navigate = useNavigate();

  const methods = useForm<SummarisedFinancialsSchemaType>({
    resolver: zodResolver(summarisedFinancialsSchema),
    defaultValues: {
      method: CalculatorsEnumsAggregationMethod.Automatic,
      businesses: [],
    },
    ...(isSuccess && data
      ? {
          values: {
            method: data.aggregationMethod || CalculatorsEnumsAggregationMethod.Automatic,
            businesses: data.aggregateChildren,
          },
        }
      : {}),
  });

  const { handleSubmit } = methods;

  const store = useCallback(
    () =>
      handleSubmit((values) => {
        roleTree?.financialScorecardId
          ? editCalculatorMutation(
              {
                application,
                calculator: roleTree.financialScorecardId,
                data: transformToScorecardDataRequest(values),
              },
              {
                onSuccess: () => {
                  navigate('../consolidated-group');
                  close();
                },
              }
            )
          : createCalculatorMutation(
              { application, data: transformToScorecardDataRequest(values) },
              {
                onSuccess: () => {
                  navigate('../consolidated-group');
                  close();
                },
              }
            );
      })(),
    [application, createCalculatorMutation, handleSubmit, navigate, close, editCalculatorMutation, roleTree]
  );

  return { methods, store };
};
