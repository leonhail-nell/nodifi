import { useHttpClientContext } from '@/providers';
import { parseStatementOfPosition } from '@/utils';
import { useMutation } from '@tanstack/react-query';
import { StatementOfPositionCalculatorFormSchemaType } from './useStatementOfPositionForm';

export const useCreateStatementOfPositionCalculator = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({ application, data }: { application?: string; data?: StatementOfPositionCalculatorFormSchemaType }) =>
      client.post(`applications/${application}/forms/calculators`, {
        ...data,
        people: data?.people.map((person) => person.id),
        businesses: data?.businesses.map((business) => business.id),
        input: parseStatementOfPosition(data),
      }),
  });
};
