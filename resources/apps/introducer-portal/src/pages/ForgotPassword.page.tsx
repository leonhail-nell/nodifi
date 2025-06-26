import { paths } from '@/routes';
import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { ForgotPasswordForm } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useCallback } from 'react';

const ForgotPassword = () => {
  const { forgotPassword } = useAuth();
  const theme = useTheme();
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
      backToLoginPath={paths.login.href()}
      onSubmit={handleSubmit}
      error={isError}
      showSent={isSuccess}
      brandLogo={theme.palette.branding.logos.large.dark}
    />
  );
};

export default ForgotPassword;
