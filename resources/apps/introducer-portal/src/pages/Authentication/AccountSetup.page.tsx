import { useTheme } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { introducerPortalPaths as paths } from '@nodifi/paths/apps/introducer-portal.paths';
import { AccountSetupForm, PageTitleMeta } from '@nodifi/ui';
import { useMutation } from '@tanstack/react-query';
import { useNavigate, useParams, useSearchParams } from 'react-router-dom';

const AccountSetup = () => {
  const { accountSetup } = useAuth();
  const theme = useTheme();
  const { token } = useParams();
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const email = searchParams.get('email');
  const { mutate, isError, isPending, failureReason } = useMutation({
    mutationFn: ({
      email,
      password,
      repeatPassword,
      token,
      termsOfUse,
    }: {
      email: string;
      password: string;
      repeatPassword: string;
      token: string;
      termsOfUse: boolean;
    }) => accountSetup(email, password, repeatPassword, termsOfUse, token),
  });

  const handlePasswordReset = async (email: string, password: string, repeatPassword: string, termsOfUse: boolean) => {
    if (!token) {
      throw Error('Token is required');
    }

    mutate(
      {
        email,
        password,
        repeatPassword,
        token,
        termsOfUse,
      },
      {
        onSuccess: (res) => {
          if (res.twoFactorSetup) {
            return navigate(paths.twoFactorSetup.href());
          }

          navigate(paths.dashboard.href());
        },
      }
    );
  };

  return (
    <>
      <PageTitleMeta>
        <title>Account Setup</title>
      </PageTitleMeta>

      <AccountSetupForm
        backToLoginPath={paths.login.href()}
        email={email}
        onPasswordReset={handlePasswordReset}
        error={isError}
        failureReason={failureReason}
        isLoading={isPending}
        brandLogo={theme.palette.branding.logos.large.dark}
        privacyPolicyUrl={'https://lmg.broker/asset/privacy-policy'}
        termsOfUseUrl={'https://lmg.broker/asset/terms-and-conditions'}
      />
    </>
  );
};

export default AccountSetup;
