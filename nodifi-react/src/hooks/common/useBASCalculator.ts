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
        totalSalesExGst: transformCurrencyToStringNumeric(quarter.totalSalesExGst || '0'),
        gstOnSales: transformCurrencyToStringNumeric(quarter.gstOnSales || '0'),
        totalPurchasesExGst: transformCurrencyToStringNumeric(quarter.totalPurchasesExGst || '0'),
        gstOnPurchases: transformCurrencyToStringNumeric(quarter.gstOnPurchases || '0'),
        adjustments: transformCurrencyToStringNumeric(quarter.adjustments || '0'),
        salariesAndWages: transformCurrencyToStringNumeric(quarter.salariesAndWages || '0'),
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
