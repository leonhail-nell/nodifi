import { statementOfPositionFormSchema } from '@/components/StatementOfPosition/StatementOfPosition.schema';
import { DateFormat } from '@/constants';
import { partySchema } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { format } from 'date-fns';
import { useCallback, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import { useDownloadBlob } from '../common';
import { useCreateStatementOfPositionCalculator } from './useCreateStatementOfPositionCalculator';
import { useEditStatementOfPositionCalculator } from './useEditStatementOfPositionCalculator';
import { useGetStatementOfPositionCalculator } from './useGetStatementOfPositionCalculator';
import { useStatementOfPositionExport } from './useStatementOfPositionExport';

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
  const [blobFile, setBlobFile] = useState('');
  const calculatorExport = useStatementOfPositionExport();

  const downloadBlob = useDownloadBlob(
    blobFile,
    `statement-of-position-${format(new Date(), DateFormat.YEAR_MONTH_DAY)}`
  );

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
        assets: {
          cashInBank: [],
          property: [],
          investmentsAndSuperannuation: [],
          vehiclesAndEquipment: [],
          businessInvestments: [],
          otherAssets: [],
        },
        liabilities: {
          creditCardsAndOverdrafts: [],
          mortgages: [],
          investmentAndMarginLoans: [],
          vehicleAndEquipmentLoans: [],
          businessLoans: [],
          otherLoans: [],
        },
      },
    },
    ...(isSuccess && data
      ? {
          values: {
            type: CalculatorsEnumsCalculatorType.StatementOfPosition,
            parties: data?.parties || [],
            input: {
              name: data.input.name || '',
              parties: data?.parties || [],
              description: data.input.description || '',
              assets: {
                cashInBank: data?.input?.assets?.cashInBank?.filter((item) => item.amount && item.description),
                property: data?.input?.assets?.property?.filter((item) => item.amount && item.description),
                investmentsAndSuperannuation: data?.input?.assets?.investmentsAndSuperannuation?.filter(
                  (item) => item.amount && item.description
                ),
                vehiclesAndEquipment: data?.input?.assets?.vehiclesAndEquipment?.filter(
                  (item) => item.amount && item.description
                ),
                businessInvestments: data?.input?.assets?.businessInvestments?.filter(
                  (item) => item.amount && item.description
                ),
                otherAssets: data?.input?.assets?.otherAssets?.filter((item) => item.amount && item.description),
              },
              liabilities: {
                creditCardsAndOverdrafts: data?.input?.liabilities?.creditCardsAndOverdrafts?.filter(
                  (item) => item.amount && item.description
                ),
                mortgages: data?.input?.liabilities?.mortgages?.filter((item) => item.amount && item.description),
                investmentAndMarginLoans: data?.input?.liabilities?.investmentAndMarginLoans?.filter(
                  (item) => item.amount && item.description
                ),
                vehicleAndEquipmentLoans: data?.input?.liabilities?.vehicleAndEquipmentLoans?.filter(
                  (item) => item.amount && item.description
                ),
                businessLoans: data?.input?.liabilities?.businessLoans?.filter(
                  (item) => item.amount && item.description
                ),
                otherLoans: data?.input?.liabilities?.otherLoans?.filter((item) => item.amount && item.description),
              },
            },
          },
        }
      : {}),
    mode: 'onChange',
  });

  const { handleSubmit } = methods;

  const store = useCallback(
    () =>
      handleSubmit((data) => {
        calculator
          ? editCalculatorMutation({ application, calculator, data }, { onSuccess: () => navigate('../../../') })
          : createCalculatorMutation({ application, data }, { onSuccess: () => navigate('../../../') });
      })(),
    [createCalculatorMutation, editCalculatorMutation, application, calculator, navigate, handleSubmit]
  );

  const handleExport = useCallback(() => {
    handleSubmit((values: StatementOfPositionCalculatorFormSchemaType) => {
      calculatorExport.mutate(values, {
        onSuccess: (file) => {
          setBlobFile(file);
          downloadBlob();
        },
      });
    })();
  }, [handleSubmit, downloadBlob, calculatorExport]);

  return { methods, store, handleExport };
};
