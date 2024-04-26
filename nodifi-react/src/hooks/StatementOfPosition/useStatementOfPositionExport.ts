import { useHttpClientContext } from '@/providers';
import { transformStatementOfPosition } from '@/utils';
import { useMutation } from '@tanstack/react-query';
import { StatementOfPositionCalculatorFormSchemaType } from './useStatementOfPositionForm';

export const useStatementOfPositionExport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useStatementOfPositionExport'],
    mutationFn: (formData: StatementOfPositionCalculatorFormSchemaType) =>
      client.post<string, unknown>(
        `calculators/statement-of-position/download`,
        transformStatementOfPosition({ input: formData.input }),
        {
          responseType: 'blob',
        }
      ),
  });
};
