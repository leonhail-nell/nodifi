import { Typography, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';
import { AuthContainer, BaseDialog, Modal, PageTitleMeta, TwoFactorEmailSetupForm, useModal } from '@nodifi/ui';
import { getServerError } from '@nodifi/utils';
import { useMutation } from '@tanstack/react-query';
import { useCallback, useState } from 'react';
import { useNavigate } from 'react-router-dom';

const TwoFactorSetup = () => {
  const { twoFactorVerifyCode, twoFactorResend } = useAuth();
  const theme = useTheme();
  const navigate = useNavigate();
  const [open, close, isOpen] = useModal(Modal.TwoFactorNotificationSentDialog);
  const [error, setError] = useState('');
  const { mutate: verify, isPending: isVerifying } = useMutation({
    mutationFn: (code: string) => twoFactorVerifyCode(code),
  });
  const { mutate: resend, isPending: isResending } = useMutation({
    mutationFn: () => twoFactorResend(),
  });

  const handleVerify = useCallback(
    (code: string) =>
      verify(code, {
        onSuccess: () => navigate(paths.dashboard.href()),
        onError: (error) => setError(getServerError(error)),
      }),
    [verify, navigate]
  );

  const handleResend = useCallback(
    () =>
      resend(undefined, {
        onSuccess: open,
        onError: (error) => setError(getServerError(error)),
      }),
    [resend, open]
  );

  return (
    <>
      <PageTitleMeta>
        <title>Email 2-Factor Setup</title>
      </PageTitleMeta>

      <AuthContainer backToLoginPath={paths.login.href()} brandLogo={theme.palette.branding.logos.large.dark}>
        <TwoFactorEmailSetupForm
          onVerify={handleVerify}
          onResend={handleResend}
          isLoading={isVerifying}
          isResending={isResending}
          error={error}
        />
      </AuthContainer>

      <BaseDialog
        title={'Email Verification Code Sent'}
        open={isOpen}
        onClose={close}
        secondaryAction={{
          text: 'Close',
          onClick: () => close(),
          buttonProps: {
            variant: 'text',
            color: 'inherit',
          },
        }}
      >
        <Typography>
          We&apos;ve sent a new code to your account&apos;s email address. If you don&apos;t see it, please check your
          Spam or Junk folder.
        </Typography>
      </BaseDialog>
    </>
  );
};

export default TwoFactorSetup;
