import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface useDuplicateApplicationRequest {
  application?: string;
}

export const useDuplicateApplication = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: useDuplicateApplicationRequest) =>
      clientApi.post(`applications/${application}/duplicate`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['applications'] });
      queryClient.invalidateQueries({ queryKey: ['applications-infinite'] });
    },
  });
};
