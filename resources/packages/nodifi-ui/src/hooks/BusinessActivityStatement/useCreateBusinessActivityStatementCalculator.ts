import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { BusinessActivityStatementCalculatorFormSchemaType } from '../useBusinessActivityStatementForm';

export const useCreateBusinessActivityStatementCalculator = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      data,
    }: {
      application?: string;
      data?: BusinessActivityStatementCalculatorFormSchemaType;
    }) =>
      client.post(`applications/${application}/forms/calculators`, {
        ...data,
        parties: data?.input?.selectedBusiness ? [data?.input?.selectedBusiness] : [],
      }),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
