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
        parties: data?.parties.map((party) => party.id),
        input: parseStatementOfPosition(data),
      }),
  });
};
