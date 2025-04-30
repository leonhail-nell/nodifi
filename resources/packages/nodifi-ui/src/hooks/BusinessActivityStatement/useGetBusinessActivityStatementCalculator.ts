import { clientApi } from '@nodifi/client-api';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { BaseCalculatorInput } from '../../types';
import { BusinessActivityStatementCalculatorFormSchemaType } from '../useBusinessActivityStatementForm';

export const transformBusinessActivityStatementCalculator = (
  data: App.Calculators.Data.CalculatorData & {
    input: BaseCalculatorInput & App.Calculators.BusinessActivityStatements.Data.BasCalculatorInput;
  }
): BusinessActivityStatementCalculatorFormSchemaType => {
  return {
    type: CalculatorsEnumsCalculatorType.BusinessActivityStatement,
    parties: data.parties || [],
    input: {
      selectedBusiness: data.parties?.at(0) || undefined,
      name: data.input?.name,
      description: data.input?.description,
      fiscalQuarters: data.input?.fiscalQuarters?.map((quarter) => ({
        endDate: quarter.endDate,
        totalSalesExGst: quarter.totalSalesExGst.currency,
        gstOnSales: quarter.gstOnSales.currency,
        totalPurchasesExGst: quarter.totalPurchasesExGst.currency,
        gstOnPurchases: quarter.gstOnPurchases.currency,
        adjustments: quarter.adjustments.currency,
        salariesAndWages: quarter.salariesAndWages.currency,
      })),
    },
  };
};

export const useGetBusinessActivityStatementCalculator = (application?: string, id?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'calculators', id],
    queryFn: (): Promise<
      App.Calculators.Data.CalculatorData & {
        input: BaseCalculatorInput & App.Calculators.BusinessActivityStatements.Data.BasCalculatorInput;
      }
    > => clientApi.get(`applications/${application}/forms/calculators/${id}`),
    enabled: !!application && !!id,
    select: transformBusinessActivityStatementCalculator,
  });
};
