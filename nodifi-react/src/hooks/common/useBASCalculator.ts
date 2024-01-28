import { BASCalculatorFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { transformCurrencyToStringNumeric } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useBASCalculator = (formData: BASCalculatorFormSchemaType) => {
  const { client } = useHttpClientContext();
  const requestData = {
    fiscalQuarters: formData?.fiscalQuarters.map((quarter) => {
      return {
        endDate: quarter.endDate,
        totalSales: parseFloat(transformCurrencyToStringNumeric(quarter.totalSales)).toFixed(2),
        totalSalesIncludesGst: quarter.totalSalesIncludesGst,
        totalPurchases: parseFloat(transformCurrencyToStringNumeric(quarter.totalPurchases)).toFixed(2),
        totalPurchasesIncludesGst: quarter.totalPurchasesIncludesGst,
        adjustments: parseFloat(transformCurrencyToStringNumeric(quarter.adjustments)).toFixed(2),
        salariesAndWages: parseFloat(transformCurrencyToStringNumeric(quarter.salariesAndWages)).toFixed(2),
      };
    }),
  };

  return useQuery<App.Calculators.Data.Bas.BasCalculatorOutput>({
    queryKey: ['getBASCalculator', requestData],
    queryFn: () => {
      return client.post('calculators/business-activity-statement', requestData);
    },
    keepPreviousData: true,
  });
};
