import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteReferenceRequest = {
  application: string;
  reference: string;
};

export const useDeleteReference = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, reference }: DeleteReferenceRequest) =>
      clientApi.delete(`applications/${application}/forms/references/${reference}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'references'] });
    },
  });
};
