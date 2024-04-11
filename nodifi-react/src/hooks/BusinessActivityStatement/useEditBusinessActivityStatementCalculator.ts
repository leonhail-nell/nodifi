import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';
import { BusinessActivityStatementCalculatorFormSchemaType } from '../common';

export const useEditBusinessActivityStatementCalculator = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({
      application,
      calculator,
      data,
    }: {
      application?: string;
      calculator: string;
      data?: BusinessActivityStatementCalculatorFormSchemaType;
    }) =>
      client.patch(`applications/${application}/forms/calculators/${calculator}`, {
        ...data,
        people: data?.people.map((person) => person.id),
        businesses: data?.businesses.map((business) => business.id),
      }),
  });
};
