import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useUploadLogo = () => {
  return useMutation({
    mutationFn: (file: File) => {
      return clientApi.post(
        `/account-settings/group/logo`,
        {
          groupLogo: file,
        },
        {
          headers: { 'Content-Type': 'multipart/form-data' },
        }
      );
    },
  });
};
