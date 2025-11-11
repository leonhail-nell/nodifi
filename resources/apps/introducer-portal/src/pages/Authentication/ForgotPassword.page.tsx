import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';
import { ForgotPasswordForm, PageTitleMeta } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useCallback } from 'react';

const ForgotPassword = () => {
  const { forgotPassword } = useAuth();
  const theme = useTheme();
  const { mutate, isError, isSuccess, isPending } = useMutation({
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
        backToLoginPath={paths.login.href()}
        onSubmit={handleSubmit}
        error={isError}
        isLoading={isPending}
        showSent={isSuccess}
        brandLogo={theme.palette.branding.logos.large.dark}
      />
    </>
  );
};

export default ForgotPassword;
