import { BusinessActivityStatementFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { transformCurrencyToStringNumeric } from '@/utils';
import { useMutation } from '@tanstack/react-query';

export const useBASCalculatorExport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['generateBASPdf'],
    mutationFn: (formData: BusinessActivityStatementFormSchemaType) =>
      client.post<string, BusinessActivityStatementFormSchemaType>(
        `calculators/business-activity-statement/download`,
        {
          selectedBusiness: formData?.selectedBusiness,
          description: formData?.description,
          name: formData?.name,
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
        },
        {
          responseType: 'blob',
        }
      ),
  });
};
