import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useArchiveApplication = () => {
  return useMutation({
    mutationFn: ({ application }: { application?: string }) => clientApi.patch(`applications/${application}/archive`),
  });
};
