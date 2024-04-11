import { useHttpClientContext } from '@/providers';
import { parseStatementOfPosition } from '@/utils';
import { useMutation } from '@tanstack/react-query';
import { StatementOfPositionCalculatorFormSchemaType } from './useStatementOfPositionForm';

export const useEditStatementOfPositionCalculator = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({
      application,
      calculator,
      data,
    }: {
      application?: string;
      calculator: string;
      data?: StatementOfPositionCalculatorFormSchemaType;
    }) =>
      client.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        people: data?.people.map((person) => person.id),
        businesses: data?.businesses.map((business) => business.id),
        input: parseStatementOfPosition(data),
      }),
  });
};
