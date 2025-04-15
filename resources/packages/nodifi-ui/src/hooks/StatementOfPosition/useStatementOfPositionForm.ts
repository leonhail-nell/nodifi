import { zodResolver } from '@hookform/resolvers/zod';
import { t } from '@nodifi/i18n';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { StatementOfPositionCalculatorFormSchemaType, statementOfPositionCalculatorFormSchema } from '../../schemas';
import { useCreateStatementOfPositionCalculator } from './useCreateStatementOfPositionCalculator';
import { useEditStatementOfPositionCalculator } from './useEditStatementOfPositionCalculator';
import { useGetStatementOfPositionCalculator } from './useGetStatementOfPositionCalculator';

export const useStatementOfPositionForm = () => {
  const { application, calculator } = useParams();
  const { data, isSuccess } = useGetStatementOfPositionCalculator(application, calculator);
  const { mutate: createCalculatorMutation } = useCreateStatementOfPositionCalculator();
  const { mutate: editCalculatorMutation } = useEditStatementOfPositionCalculator();

  const navigate = useNavigate();

  const methods = useForm<StatementOfPositionCalculatorFormSchemaType>({
    resolver: zodResolver(statementOfPositionCalculatorFormSchema),
    defaultValues: {
      type: CalculatorsEnumsCalculatorType.StatementOfPosition,
      parties: [],
      input: {
        parties: [],
        name: '',
        description: '',
        cash: [{ asset: { description: '', amount: '' }, liability: { description: '', amount: '' } }],
        property: [{ asset: { description: '', amount: '' }, liability: { description: '', amount: '' } }],
        investment: [
          {
            asset: { description: '', amount: '' },
            liability: { description: '', amount: '' },
          },
        ],
        vehicle: [
          {
            asset: { description: '', amount: '' },
            liability: { description: '', amount: '' },
          },
        ],
        business: [{ asset: { description: '', amount: '' }, liability: { description: '', amount: '' } }],
        other: [{ asset: { description: '', amount: '' }, liability: { description: '', amount: '' } }],
      },
    },
    ...(isSuccess && data
      ? {
          values: {
            type: CalculatorsEnumsCalculatorType.StatementOfPosition,
            parties: data?.parties || [],
            input: {
              ...data.input,
              name: data.input.name || '',
              parties: data?.parties || [],
              description: data.input.description || '',
            },
          },
        }
      : {}),
    mode: 'onChange',
  });

  const { handleSubmit, setError } = methods;

  const store = useCallback(
    () =>
      handleSubmit((data) => {
        if (data.input.parties.length < 1) {
          setError(
            'input.parties',
            { type: 'custom', message: t('common.required', { ns: 'fields', field: 'An entity' }) },
            { shouldFocus: true }
          );
          return;
        }

        return calculator
          ? editCalculatorMutation({ application, calculator, data }, { onSuccess: () => navigate('../../../') })
          : createCalculatorMutation({ application, data }, { onSuccess: () => navigate('../../../') });
      })(),
    [createCalculatorMutation, editCalculatorMutation, application, calculator, navigate, handleSubmit, setError]
  );

  return { methods, store };
};
