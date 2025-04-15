import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';
import { BusinessActivityStatementFormSchemaType } from '../schemas';

export const useBASCalculator = (formData?: { input?: BusinessActivityStatementFormSchemaType }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.BusinessActivityStatements.Data.BasCalculatorOutput>({
    queryKey: ['calculators', 'business-activity-statement', formData?.input],
    queryFn: () => {
      return client.post('calculators/business-activity-statement', formData?.input);
    },
    enabled: !!formData?.input?.fiscalQuarters,
    keepPreviousData: true,
  });
};
