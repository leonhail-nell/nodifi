import { zodResolver } from '@hookform/resolvers/zod';
import {
  CalculatorsEnumsAggregationMethod,
  CalculatorsEnumsCalculatorType,
  CalculatorsEnumsDataSource,
} from '@nodifi/types';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';
import { z } from 'zod';
import { Modal } from '../../constants';
import { useRoleTree } from '../CommercialLending/Discovery/useRoleTree';
import { useModal } from '../useModal';
import { useCreateFinancialScorecardCalculator } from './useCreateFinancialScorecardCalculator';
import { useEditFinancialScorecardCalculator } from './useEditFinancialScorecardCalculator';
import { useGetFinancialScorecardCalculator } from './useGetFinancialScorecardCalculator';

const summarisedFinancialsSchema = z
  .object({
    method: z.enum([CalculatorsEnumsAggregationMethod.Automatic, CalculatorsEnumsAggregationMethod.Manual]),
    dataSource: z.enum([CalculatorsEnumsDataSource.All, CalculatorsEnumsDataSource.Manual]).or(z.null()),
    scorecards: z.string().optional().array(),
  })
  .superRefine(({ method, scorecards }, ctx) => {
    if (method === CalculatorsEnumsAggregationMethod.Automatic && scorecards.length === 0) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Please select one or more structures.',
        path: ['scorecards'],
      });
    }
  });

type SummarisedFinancialsSchemaType = z.infer<typeof summarisedFinancialsSchema>;

const transformToScorecardDataRequest = (data?: SummarisedFinancialsSchemaType) => {
  return {
    type: CalculatorsEnumsCalculatorType.FinancialScorecard,
    parties: [],
    aggregationMethod: data?.method ?? CalculatorsEnumsAggregationMethod.Automatic,
    aggregateChildren: data?.scorecards,
    dataSource: data?.dataSource,
  };
};

export const useSummarisedFinancialsForm = () => {
  const [, close] = useModal(Modal.ConfigureSummarisedFinancials);
  const { application } = useParams();
  const { data: roleTree } = useRoleTree(application);
  const { data, isSuccess } = useGetFinancialScorecardCalculator(application, roleTree?.financialScorecardId);
  const { mutate: createCalculatorMutation, isPending: createLoading } = useCreateFinancialScorecardCalculator();
  const { mutate: editCalculatorMutation, isPending: updateLoading } = useEditFinancialScorecardCalculator();

  const navigate = useNavigate();

  const methods = useForm<SummarisedFinancialsSchemaType>({
    resolver: zodResolver(summarisedFinancialsSchema),
    defaultValues: {
      method: CalculatorsEnumsAggregationMethod.Automatic,
      dataSource: CalculatorsEnumsDataSource.All,
      scorecards: [],
    },
    ...(isSuccess && data
      ? {
          values: {
            method: data.aggregationMethod || CalculatorsEnumsAggregationMethod.Automatic,
            dataSource: data.dataSource || CalculatorsEnumsDataSource.All,
            scorecards: data.aggregateChildren,
          },
        }
      : {}),
  });

  const { handleSubmit } = methods;

  const store = useCallback(
    () =>
      handleSubmit((values) =>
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
            )
      )(),
    [application, createCalculatorMutation, handleSubmit, navigate, close, editCalculatorMutation, roleTree]
  );

  return { methods, store, loading: createLoading || updateLoading };
};
