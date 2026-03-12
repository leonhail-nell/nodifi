import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UseDuplicateApplicationRequest {
  application?: string;
}

export const useDuplicateApplication = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: UseDuplicateApplicationRequest) =>
      clientApi.post<App.Data.Applications.ApplicationRowData>(`applications/${application}/duplicate`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['applications'] });
      queryClient.invalidateQueries({ queryKey: ['applications-infinite'] });
    },
  });
};
