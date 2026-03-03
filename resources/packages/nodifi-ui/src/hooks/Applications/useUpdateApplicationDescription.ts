import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateApplicationDescriptionParams = {
  application: string;
  description: string;
};

export const useUpdateApplicationDescription = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, description }: UpdateApplicationDescriptionParams) =>
      clientApi.patch(`applications/${application}/description`, {
        description,
      }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application],
      });
    },
  });
};
