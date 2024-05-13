import { useHttpClientContext } from '@/providers';
import { StatementOfPositionCalculatorFormSchemaType } from '@/schemas';
import { useMutation } from '@tanstack/react-query';

export const useStatementOfPositionExport = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useStatementOfPositionExport'],
    mutationFn: (formData: StatementOfPositionCalculatorFormSchemaType) =>
      client.post<string, unknown>(`calculators/statement-of-position/download`, formData.input, {
        responseType: 'blob',
      }),
  });
};
