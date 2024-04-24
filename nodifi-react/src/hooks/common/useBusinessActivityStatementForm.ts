import { businessActivityStatementFormSchema } from '@/components/BASCalculator/BASCalculatorForm';
import { DateFormat } from '@/constants';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { endOfQuarter, format } from 'date-fns';
import { useCallback, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import {
  useCreateBusinessActivityStatementCalculator,
  useEditBusinessActivityStatementCalculator,
  useGetBusinessActivityStatementCalculator,
} from '../BusinessActivityStatement';
import { useBASCalculatorExport } from './useBASCalculatorExport';
import { useDownloadBlob } from './useDownloadBlob';

export const businessActivityStatementCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.BusinessActivityStatement),
  parties: z.array(
    z.object({
      id: z.string(),
      kind: z.object({
        id: z.string(),
        name: z.string(),
      }),
      name: z.string(),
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
  const { mutate: createCalculatorMutation } = useCreateBusinessActivityStatementCalculator();
  const { mutate: editCalculatorMutation } = useEditBusinessActivityStatementCalculator();

  const navigate = useNavigate();

  const methods = useForm<BusinessActivityStatementCalculatorFormSchemaType>({
    resolver: zodResolver(businessActivityStatementCalculatorFormSchema),
    defaultValues: {
      type: CalculatorsEnumsCalculatorType.BusinessActivityStatement,
      parties: [],
      input: {
        selectedBusiness: {
          id: '',
          kind: {
            id: '',
            name: '',
          },
          name: '',
        },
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

  const [blobFile, setBlobFile] = useState('');
  const calculatorExport = useBASCalculatorExport();
  const downloadBlob = useDownloadBlob(blobFile, `business-activity-statement-${format(new Date(), 'yyyyMMddss')}`);

  const handleExport = useCallback(async () => {
    const file = await calculatorExport.mutateAsync({
      name: getValues('input.name'),
      description: getValues('input.description'),
      fiscalQuarters: getValues('input.fiscalQuarters'),
    });

    setBlobFile(file);
    downloadBlob();
  }, [getValues, downloadBlob, calculatorExport]);

  return { methods, store, handleExport, getValues };
};
