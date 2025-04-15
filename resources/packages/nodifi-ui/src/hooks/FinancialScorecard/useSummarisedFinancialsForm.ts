import { zodResolver } from '@hookform/resolvers/zod';
import {
  CalculatorsEnumsAggregationMethod,
  CalculatorsEnumsCalculatorType,
  CalculatorsEnumsDataSource,
} from '@nodifi/types';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import { Modal } from '../../constants';
import { useRoleTree } from '../CommercialLending/Discovery/useRoleTree';
import { useModal } from '../useModal';
import { useCreateFinancialScorecardCalculator } from './useCreateFinancialScorecardCalculator';
import { useEditFinancialScorecardCalculator } from './useEditFinancialScorecardCalculator';
import { useGetFinancialScorecardCalculator } from './useGetFinancialScorecardCalculator';

export const summarisedFinancialsSchema = z
  .object({
    method: z.enum([CalculatorsEnumsAggregationMethod.Automatic, CalculatorsEnumsAggregationMethod.Manual]),
    dataSource: z.enum([CalculatorsEnumsDataSource.All, CalculatorsEnumsDataSource.Manual]).or(z.null()),
    businesses: z.string().optional().array(),
  })
  .superRefine(({ method, businesses }, ctx) => {
    if (method === CalculatorsEnumsAggregationMethod.Automatic && businesses.length === 0) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Please select one or more businesses',
        path: ['businesses'],
      });
    }
  });

export type SummarisedFinancialsSchemaType = z.infer<typeof summarisedFinancialsSchema>;

export const transformToScorecardDataRequest = (data?: SummarisedFinancialsSchemaType) => {
  return {
    type: CalculatorsEnumsCalculatorType.FinancialScorecard,
    parties: [],
    aggregationMethod: data?.method ?? CalculatorsEnumsAggregationMethod.Automatic,
    aggregateChildren: data?.businesses,
    dataSource: data?.dataSource,
  };
};

export const useSummarisedFinancialsForm = () => {
  const [, close] = useModal(Modal.ConfigureSummarisedFinancials);
  const { application } = useParams();
  const { data: roleTree } = useRoleTree(application);
  const { data, isSuccess } = useGetFinancialScorecardCalculator(application, roleTree?.financialScorecardId);
  const { mutate: createCalculatorMutation, isLoading: createLoading } = useCreateFinancialScorecardCalculator();
  const { mutate: editCalculatorMutation, isLoading: updateLoading } = useEditFinancialScorecardCalculator();

  const navigate = useNavigate();

  const methods = useForm<SummarisedFinancialsSchemaType>({
    resolver: zodResolver(summarisedFinancialsSchema),
    defaultValues: {
      method: CalculatorsEnumsAggregationMethod.Automatic,
      dataSource: CalculatorsEnumsDataSource.All,
      businesses: [],
    },
    ...(isSuccess && data
      ? {
          values: {
            method: data.aggregationMethod || CalculatorsEnumsAggregationMethod.Automatic,
            dataSource: data.dataSource || CalculatorsEnumsDataSource.All,
            businesses: data.aggregateChildren,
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
