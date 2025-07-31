import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type ResetTwoFactorRequest = {
  password: string;
};

export const useResetTwoFactor = () => {
  return useMutation({
    mutationFn: ({ password }: ResetTwoFactorRequest) =>
      clientApi.post(`users/two-factor/reset`, {
        password,
      }),
  });
};
