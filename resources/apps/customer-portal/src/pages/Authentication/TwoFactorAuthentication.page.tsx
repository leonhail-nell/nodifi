import { Typography, useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { BaseDialog, Modal, PageTitleMeta, TwoFactorEmailAuthenticationForm, useModal } from '@nodifi/ui';
import { getServerError } from '@nodifi/utils';
import { useMutation } from '@tanstack/react-query';
import { useCallback, useState } from 'react';
import { useNavigate } from 'react-router';

const TwoFactorAuthentication = () => {
  const { twoFactorChallenge, twoFactorResend } = useAuth();
  const theme = useTheme();
  const navigate = useNavigate();
  const [open, close, isOpen] = useModal(Modal.TwoFactorNotificationSentDialog);
  const [error, setError] = useState('');
  const { mutate: verify, isPending: isVerifying } = useMutation({
    mutationFn: (codes: { code?: string; recoveryCode?: string }) => twoFactorChallenge(codes),
  });
  const { mutate: resend, isPending: isResending } = useMutation({
    mutationFn: () => twoFactorResend(),
  });

  const handleVerify = useCallback(
    (code: string) =>
      verify(
        {
          code,
        },
        {
          onSuccess: () => navigate(paths.applications.href()),
          onError: (error) => setError(getServerError(error)),
        }
      ),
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
        <title>2-Factor Authentication</title>
      </PageTitleMeta>

      <TwoFactorEmailAuthenticationForm
        onVerify={handleVerify}
        onResend={handleResend}
        backToLoginPath={paths.login.href()}
        error={error}
        brandLogo={theme.palette.branding.logos.large.dark}
        isLoading={isVerifying}
        isResending={isResending}
      />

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

export default TwoFactorAuthentication;
