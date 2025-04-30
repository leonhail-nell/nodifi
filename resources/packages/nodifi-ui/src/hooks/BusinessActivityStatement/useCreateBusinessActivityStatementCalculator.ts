import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { BusinessActivityStatementCalculatorFormSchemaType } from '../useBusinessActivityStatementForm';

export const useCreateBusinessActivityStatementCalculator = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      data,
    }: {
      application?: string;
      data?: BusinessActivityStatementCalculatorFormSchemaType;
    }) =>
      clientApi.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data?.input?.selectedBusiness] : [],
      }),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
