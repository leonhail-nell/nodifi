import { useMutation } from '@tanstack/react-query';
import { format } from 'date-fns';
import { DateFormat } from '../constants';
import { useHttpClientContext } from '../providers';
import { BusinessActivityStatementFormSchemaType } from '../schemas';
import { transformCurrencyToStringNumeric } from '../utils';
import { useDownload } from './useDownload';

export const useBASCalculatorExport = () => {
  const { client } = useHttpClientContext();
  const { download } = useDownload();

  return useMutation({
    mutationKey: ['generateBASPdf'],
    mutationFn: (formData: BusinessActivityStatementFormSchemaType) =>
      client.post<Blob, BusinessActivityStatementFormSchemaType>(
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
    onSuccess: (data, { name }) => {
      download({
        data,
        filename: `business-activity-statement-${name}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}`,
      });
    },
  });
};
