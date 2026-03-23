import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface UseDuplicateApplicationRequest {
  application?: string;
}

export const useDuplicateApplication = () => {
  return useMutation({
    mutationFn: ({ application }: UseDuplicateApplicationRequest) =>
      clientApi.post<App.Data.Applications.ApplicationRowData>(`applications/${application}/duplicate`),
  });
};
