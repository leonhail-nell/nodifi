import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useCompleteCreditPaper = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, creditPaper }: { application?: string; creditPaper?: string }) =>
      client.put(`applications/${application}/forms/credit-papers/${creditPaper}`),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useCreditPapers'] }),
  });
};
