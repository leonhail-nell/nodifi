import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UpdateApplicationDescriptionParams = {
  application: string;
  description: string;
};

export const useUpdateApplicationDescription = () => {
  return useMutation({
    mutationFn: ({ application, description }: UpdateApplicationDescriptionParams) =>
      clientApi.patch(`applications/${application}/description`, {
        description,
      }),
  });
};
