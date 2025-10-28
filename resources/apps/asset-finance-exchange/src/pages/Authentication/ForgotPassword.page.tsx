import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { afxPaths as paths } from '@nodifi/paths/apps/afx.paths';
import { ForgotPasswordForm, PageTitleMeta } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useCallback } from 'react';

const ForgotPasswordPage = () => {
  const { forgotPassword } = useAuth();
  const theme = useTheme();
  const { mutate, isError, isSuccess, isLoading } = useMutation({
    mutationFn: ({ email }: { email: string }) => forgotPassword(email),
  });

  const handleSubmit = useCallback(
    (email: string) => {
      mutate({ email });
    },
    [mutate]
  );

  return (
    <>
      <PageTitleMeta>
        <title>Forgot Password</title>
      </PageTitleMeta>

      <ForgotPasswordForm
        backToLoginPath={paths.home.href()}
        onSubmit={handleSubmit}
        brandLogo={theme.palette.branding.logos.large.dark}
        error={isError}
        showSent={isSuccess}
        isLoading={isLoading}
      />
    </>
  );
};

export default ForgotPasswordPage;
