import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UpdatePasswordRequest = {
  currentPassword: string;
  password: string;
  passwordConfirmation: string;
};

export const useUpdatePassword = () => {
  return useMutation({
    mutationFn: ({ currentPassword, password, passwordConfirmation }: UpdatePasswordRequest) =>
      clientApi.post(`users/password/update`, {
        current_password: currentPassword,
        password,
        password_confirmation: passwordConfirmation,
      }),
  });
};
