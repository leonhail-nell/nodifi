import { businessActivityStatementFormSchema } from '@/components/BASCalculator/BASCalculatorForm';
import { DateFormat } from '@/constants';
import { CalculatorsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { endOfQuarter, format } from 'date-fns';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import {
  useCreateBusinessActivityStatmentCalculator,
  useEditBusinessActivityStatementCalculator,
  useGetBusinessActivityStatementCalculator,
} from '../BusinessActivityStatement';

export const businessActivityStatementCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsCalculatorType.BusinessActivityStatement),
  people: z.array(
    z.object({
      id: z.string(),
      name: z.string(),
    })
  ),
  businesses: z.array(
    z.object({
      id: z.string(),
      registeredBusinessName: z.string(),
    })
  ),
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
  const { mutate: createCalculatorMutation } = useCreateBusinessActivityStatmentCalculator();
  const { mutate: editCalculatorMutation } = useEditBusinessActivityStatementCalculator();

  const navigate = useNavigate();

  const methods = useForm<BusinessActivityStatementCalculatorFormSchemaType>({
    resolver: zodResolver(businessActivityStatementCalculatorFormSchema),
    defaultValues: {
      type: CalculatorsCalculatorType.BusinessActivityStatement,
      people: [],
      businesses: [],
      input: {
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
            type: CalculatorsCalculatorType.BusinessActivityStatement,
            people: data?.people || [],
            businesses: data?.businesses || [],
            input: {
              name: data.input.name || '',
              description: data.input.description,
              fiscalQuarters: data.input?.fiscalQuarters,
            },
          },
        }
      : {}),
    mode: 'onChange',
  });

  const { handleSubmit, getValues } = methods;

  const store = useCallback(
    () =>
      handleSubmit((data) => {
        calculator
          ? editCalculatorMutation({ application, calculator, data }, { onSuccess: () => navigate('../../../') })
          : createCalculatorMutation({ application, data }, { onSuccess: () => navigate('../../../') });
      })(),
    [createCalculatorMutation, editCalculatorMutation, application, calculator, navigate, handleSubmit]
  );

  return { methods, store, getValues };
};
