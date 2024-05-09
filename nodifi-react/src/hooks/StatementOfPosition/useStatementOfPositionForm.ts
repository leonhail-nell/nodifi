import { statementOfPositionFormSchema } from '@/components/StatementOfPosition/StatementOfPosition.schema';
import {
  useCreateStatementOfPositionCalculator,
  useEditStatementOfPositionCalculator,
  useGetStatementOfPositionCalculator,
} from '@/hooks';
import { partySchema } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { t } from 'i18next';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';

export const statementOfPositionCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.StatementOfPosition),
  parties: z.array(partySchema),
  input: statementOfPositionFormSchema,
});

export type StatementOfPositionCalculatorFormSchemaType = z.infer<typeof statementOfPositionCalculatorFormSchema>;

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
        cash: [
          { cashInBank: { description: '', amount: '' }, creditCardsAndOverdrafts: { description: '', amount: '' } },
        ],
        property: [{ property: { description: '', amount: '' }, mortgages: { description: '', amount: '' } }],
        investment: [
          {
            investmentsAndSuperannuation: { description: '', amount: '' },
            investmentAndMarginLoans: { description: '', amount: '' },
          },
        ],
        vehicle: [
          {
            vehiclesAndEquipment: { description: '', amount: '' },
            vehiclesAndEquipmentLoans: { description: '', amount: '' },
          },
        ],
        business: [
          { businessInvestments: { description: '', amount: '' }, businessLoans: { description: '', amount: '' } },
        ],
        other: [{ otherAssets: { description: '', amount: '' }, otherLoans: { description: '', amount: '' } }],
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
            { type: 'custom', message: t('autocomplete.parties', { ns: 'fields' }) },
            { shouldFocus: true }
          );
          return;
        }

        calculator
          ? editCalculatorMutation({ application, calculator, data }, { onSuccess: () => navigate('../../../') })
          : createCalculatorMutation({ application, data }, { onSuccess: () => navigate('../../../') });
      })(),
    [createCalculatorMutation, editCalculatorMutation, application, calculator, navigate, handleSubmit, setError]
  );

  return { methods, store };
};
