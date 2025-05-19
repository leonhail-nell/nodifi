import { paths } from '@/routes';
import { useAuth } from '@nodifi/auth';
import { ForgotPasswordForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useCallback } from 'react';

const ForgotPassword = () => {
  const { forgotPassword } = useAuth();
  const { mutate, isError, isSuccess } = useMutation({
    mutationFn: ({ email }: { email: string }) => forgotPassword(email),
  });

  const handleSubmit = useCallback(
    (email: string) => {
      mutate({ email });
    },
    [mutate]
  );

  return (
    <ForgotPasswordForm
      backToLoginPath={paths.home.path}
      onSubmit={handleSubmit}
      error={isError}
      showSent={isSuccess}
      brandLogo={`${import.meta.env.VITE_S3_URL}/img/lmg-asset-finance.svg`}
    />
  );
};

export default ForgotPassword;
