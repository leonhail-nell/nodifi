import { BASCalculatorFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { transformCurrencyToStringNumeric } from '@/utils';
import { useMutation } from '@tanstack/react-query';

export const useBASCalculatorExport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['generateBASPdf'],
    mutationFn: (formData: BASCalculatorFormSchemaType) =>
      client.post<string, BASCalculatorFormSchemaType>(
        `calculators/business-activity-statement/download`,
        {
          description: formData?.description,
          name: formData?.name,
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
        },
        {
          responseType: 'blob',
        }
      ),
  });
};
