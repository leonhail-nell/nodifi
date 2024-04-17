import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { BusinessActivityStatementCalculatorFormSchemaType } from '../common';

export const useCreateBusinessActivityStatmentCalculator = () => {
  const { client } = useHttpClientContext();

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
        parties: data?.parties.map((party) => party.id),
      }),
  });
};
