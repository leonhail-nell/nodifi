import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { BusinessActivityStatementFormSchemaType } from '../schemas';

export const useBASCalculator = (formData?: { input?: BusinessActivityStatementFormSchemaType }) => {
  return useQuery<App.Calculators.BusinessActivityStatements.Data.BasCalculatorOutput>({
    queryKey: ['calculators', 'business-activity-statement', formData?.input],
    queryFn: () => {
      return clientApi.post('calculators/business-activity-statement', formData?.input);
    },
    enabled: !!formData?.input?.fiscalQuarters,
    placeholderData: keepPreviousData,
  });
};
