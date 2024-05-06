import { financialScorecardFormSchema } from '@/components/FinancialScorecard/FinancialScorecard.schema';
import { NumberOfPeriodsOptions } from '@/constants';
import {
  useBusiness,
  useCreateFinancialScorecardCalculator,
  useEditFinancialScorecardCalculator,
  useGetFinancialScorecardCalculator,
  useNode,
  useRoleTree,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { partySchema } from '@/schemas';
import {
  CalculatorsEnumsAggregationMethod,
  CalculatorsEnumsCalculatorType,
  CalculatorsFinancialScorecardEnumsDataType,
  CalculatorsFinancialScorecardEnumsPeriodType,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { getYear } from 'date-fns';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { z } from 'zod';

export const financialScorecardCalculatorSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.FinancialScorecard),
  parties: z.array(partySchema),
  input: financialScorecardFormSchema.optional().nullable(),
  aggregationMethod: z
    .enum([CalculatorsEnumsAggregationMethod.Automatic, CalculatorsEnumsAggregationMethod.Manual])
    .nullable(),
});

export type FinancialScorecardCalculatorSchemaType = z.infer<typeof financialScorecardCalculatorSchema>;

export const useFinancialScorecardForm = () => {
  const { application, node: nodeId } = useParams();
  const notification = useNotifications();
  const { data: roleTree } = useRoleTree(application);
  const { data: node } = useNode(application, nodeId);
  const { data: business } = useBusiness(application, node?.entity.id);
  const { data, isSuccess } = useGetFinancialScorecardCalculator(
    application,
    business?.financialScorecardId ?? roleTree?.financialScorecardId
  );
  const { mutate: createCalculatorMutation } = useCreateFinancialScorecardCalculator();
  const { mutate: editCalculatorMutation } = useEditFinancialScorecardCalculator();

  const methods = useForm<FinancialScorecardCalculatorSchemaType>({
    resolver: zodResolver(financialScorecardCalculatorSchema),
    defaultValues: {
      type: CalculatorsEnumsCalculatorType.FinancialScorecard,
      aggregationMethod: CalculatorsEnumsAggregationMethod.Automatic,
      parties: [],
      input: {
        businessId: '',
        businessName: '',
        numberOfPeriods: NumberOfPeriodsOptions[0],
        periodType: CalculatorsFinancialScorecardEnumsPeriodType.Financial,
        periods: [],
        description: '',
        toYear: getYear(new Date()).toString(),
      },
    },
    ...(isSuccess && data
      ? {
          values: {
            type: CalculatorsEnumsCalculatorType.FinancialScorecard,
            parties: data?.parties || [],
            aggregationMethod: data?.aggregationMethod,
            input: {
              selectedBusiness:
                data?.parties?.at(0) ??
                (data?.isAggregable ? { id: '', kind: { id: '', name: '' }, name: 'Consolidated Group' } : undefined),
              businessId: data?.parties?.at(0)?.id || data?.id,
              businessName: data?.parties?.at(0)?.name || '',
              numberOfPeriods: data?.input?.numberOfPeriods || NumberOfPeriodsOptions[0],
              periodType: data?.input?.periodType || CalculatorsFinancialScorecardEnumsPeriodType.Financial,
              periods:
                data?.input?.periods?.map((period) => ({
                  ...period,
                  grossMargin: period.grossMargin.value,
                  netProfitAfterTax: period.netProfitAfterTax.value,
                  ebitdao: period.ebitdao.value,
                  operatingExpenses: period.operatingExpenses.value,
                  operatingRevenue: period.operatingRevenue.value,
                  costOfGoodsSold: period.costOfGoodsSold.value,
                  taxPaid: period.taxPaid.value,
                  netProfitBeforeTax: period.netProfitBeforeTax.value,
                  interestPaid: period.interestPaid.value,
                  depreciationAmount: period.depreciationAmount.value,
                  totalIncomeExpenseAdjustments: period.totalIncomeExpenseAdjustments.value,
                  ownersSalaryAdjustments: period.ownersSalaryAdjustments.value,
                  dividends: period.dividends.value,
                  balanceSheet: {
                    numberOfMonths: period.balanceSheet?.numberOfMonths || '',
                    cash: period.balanceSheet?.cash.value || '',
                    accountsReceivable: period.balanceSheet?.accountsReceivable.value || '',
                    accountsPayable: period.balanceSheet?.accountsPayable.value || '',
                    totalLiabilities: period.balanceSheet?.totalLiabilities.value || '',
                    totalCurrentLiabilities: period.balanceSheet?.totalCurrentLiabilities.value || '',
                    inventory: period.balanceSheet?.inventory.value || '',
                    fixedAssets: period.balanceSheet?.fixedAssets.value || '',
                    totalAssets: period.balanceSheet?.totalAssets.value || '',
                    totalCurrentAssets: period.balanceSheet?.totalCurrentAssets.value || '',
                  },
                  lending: {
                    totalExistingLending: period.lending?.totalExistingLending.value || '',
                    currentLoans: period.lending?.currentLoans.value || '',
                    nonCurrentLoans: period.lending?.nonCurrentLoans.value || '',
                  },
                  cashRatio: period.cashRatio,
                  annualisationCommentary: period?.annualisationCommentary || {},
                  annualised: {
                    ...period,
                    year: period.year,
                    dataType: CalculatorsFinancialScorecardEnumsDataType.Interim,
                    grossMargin: period.grossMargin.value,
                    netProfitAfterTax: period.netProfitAfterTax.value,
                    ebitdao: period.ebitdao.value,
                    operatingExpenses: period.operatingExpenses.value,
                    operatingRevenue: period.operatingRevenue.value,
                    costOfGoodsSold: period.costOfGoodsSold.value,
                    taxPaid: period.taxPaid.value,
                    netProfitBeforeTax: period.netProfitBeforeTax.value,
                    interestPaid: period.interestPaid.value,
                    depreciationAmount: period.depreciationAmount.value,
                    totalIncomeExpenseAdjustments: period.totalIncomeExpenseAdjustments.value,
                    ownersSalaryAdjustments: period.ownersSalaryAdjustments.value,
                    dividends: period.dividends.value,
                    balanceSheet: {
                      numberOfMonths: period.balanceSheet?.numberOfMonths || '',
                      cash: period.balanceSheet?.cash.value || '',
                      accountsReceivable: period.balanceSheet?.accountsReceivable.value || '',
                      accountsPayable: period.balanceSheet?.accountsPayable.value || '',
                      totalLiabilities: period.balanceSheet?.totalLiabilities.value || '',
                      totalCurrentLiabilities: period.balanceSheet?.totalCurrentLiabilities.value || '',
                      inventory: period.balanceSheet?.inventory.value || '',
                      fixedAssets: period.balanceSheet?.fixedAssets.value || '',
                      totalAssets: period.balanceSheet?.totalAssets.value || '',
                      totalCurrentAssets: period.balanceSheet?.totalCurrentAssets.value || '',
                    },
                    lending: {
                      totalExistingLending: period.lending?.totalExistingLending.value || '',
                      currentLoans: period.lending?.currentLoans.value || '',
                      nonCurrentLoans: period.lending?.nonCurrentLoans.value || '',
                    },
                  },
                })) || [],
              description: data?.input?.description,
              toYear: data?.input?.toYear || getYear(new Date()).toString(),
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
        business?.financialScorecardId || roleTree?.financialScorecardId
          ? editCalculatorMutation(
              { application, calculator: business?.financialScorecardId ?? roleTree?.financialScorecardId, data },
              {
                onSuccess: () =>
                  notification.addNotification({
                    title: 'Saved Successfully',
                    severity: 'success',
                  }),
              }
            )
          : createCalculatorMutation(
              { application, data },
              {
                onSuccess: () =>
                  notification.addNotification({
                    title: 'Saved Successfully',
                    severity: 'success',
                  }),
              }
            );
      })(),
    [application, business, roleTree, editCalculatorMutation, createCalculatorMutation, handleSubmit, notification]
  );

  return { methods, store };
};
