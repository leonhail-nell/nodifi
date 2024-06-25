import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteReferenceRequest = {
  application: string;
  reference: string;
};

export const useDeleteReference = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, reference }: DeleteReferenceRequest) =>
      client.delete(`applications/${application}/forms/references/${reference}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useReferences'] });
      queryClient.invalidateQueries({ queryKey: ['useReference'] });
    },
  });
};
