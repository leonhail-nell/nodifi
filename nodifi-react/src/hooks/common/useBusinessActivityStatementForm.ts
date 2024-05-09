import { businessActivityStatementFormSchema } from '@/components/BASCalculator/BASCalculatorForm';
import { DateFormat } from '@/constants';
import { partySchema } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { endOfQuarter, format } from 'date-fns';
import { t } from 'i18next';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import {
  useCreateBusinessActivityStatementCalculator,
  useEditBusinessActivityStatementCalculator,
  useGetBusinessActivityStatementCalculator,
} from '../BusinessActivityStatement';

export const businessActivityStatementCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.BusinessActivityStatement),
  parties: z.array(partySchema),
  input: businessActivityStatementFormSchema,
});

export type BusinessActivityStatementCalculatorFormSchemaType = z.infer<
  typeof businessActivityStatementCalculatorFormSchema
>;

const endOfFirstFiscalQuarter = format(
  endOfQuarter(new Date(new Date().getFullYear(), 6, 1)),
  DateFormat.YEAR_MONTH_DAY
);

export const useBusinessActivityStatementForm = () => {
  const { application, calculator } = useParams();
  const { data, isSuccess } = useGetBusinessActivityStatementCalculator(application, calculator);
  const { mutate: createCalculatorMutation } = useCreateBusinessActivityStatementCalculator();
  const { mutate: editCalculatorMutation } = useEditBusinessActivityStatementCalculator();

  const navigate = useNavigate();

  const methods = useForm<BusinessActivityStatementCalculatorFormSchemaType>({
    resolver: zodResolver(businessActivityStatementCalculatorFormSchema),
    defaultValues: {
      type: CalculatorsEnumsCalculatorType.BusinessActivityStatement,
      parties: [],
      input: {
        selectedBusiness: undefined,
        name: '',
        description: '',
        fiscalQuarters: [
          {
            endDate: endOfFirstFiscalQuarter,
            totalSalesExGst: '',
            gstOnSales: '',
            totalPurchasesExGst: '',
            gstOnPurchases: '',
            adjustments: '',
            salariesAndWages: '',
          },
        ],
      },
    },
    ...(isSuccess && data
      ? {
          values: {
            type: CalculatorsEnumsCalculatorType.BusinessActivityStatement,
            parties: data?.parties || [],
            input: data?.input,
          },
        }
      : {}),
    mode: 'onChange',
  });

  const { handleSubmit, getValues, setError } = methods;

  const store = useCallback(
    () =>
      handleSubmit((data) => {
        if (!data.input.selectedBusiness) {
          setError(
            'input.selectedBusiness',
            { type: 'custom', message: t('autocomplete.business', { ns: 'fields' }) },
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

  return { methods, store, getValues };
};
