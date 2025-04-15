import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useUploadLogo = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: (file: File) => {
      return client.post(
        `/account-settings/group/logo`,
        {
          groupLogo: file,
        },
        {
          headers: { 'Content-Type': 'multipart/form-data' },
        }
      );
    },
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['users', 'current-user'] }),
  });
};
