import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { EditBusinessIncomeType } from '../../pages/CommercialAsset/EditBusinessIncome.page';

const transformResponse = (
  data: App.ApplicationForms.Incomes.Data.Responses.BusinessIncomeData
): EditBusinessIncomeType => {
  return {
    incomeVerificationMethod: data.incomeVerificationMethod,
    reportingPeriod: data.reportingPeriod,
    revenue: data.revenue?.value ?? '',
    depreciation: data.depreciation?.value ?? '',
    profitBeforeTaxAnnual: data.profitBeforeTaxAnnual?.value ?? '',
  };
};

export const useEntityStructureBusinessIncome = (application?: string, business?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'incomes', 'business', business],
    queryFn: (): Promise<App.ApplicationForms.Incomes.Data.Responses.BusinessIncomeData> =>
      clientApi.get(`applications/${application}/forms/incomes/business/${business}`),
    enabled: !!application && !!business,
    select: transformResponse,
  });
};
