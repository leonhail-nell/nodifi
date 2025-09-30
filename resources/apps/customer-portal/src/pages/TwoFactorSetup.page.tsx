import { NavigationBack } from '@/components/common/NavigationBack.component';
import { paths } from '@/routes/paths';
import { useAuth } from '@nodifi/auth';
import {
  PageContainer,
  PageContent,
  PageHeader,
  TwoFactorRecoveryCodesForm,
  TwoFactorSetupForm,
  useNavigation,
} from '@nodifi/ui';
import { useMutation, useQuery } from '@tanstack/react-query';
import { useNavigate } from 'react-router-dom';

const TwoFactorSetup = () => {
  const navigate = useNavigate();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.accountSettings.href()),
    navigateLabel: 'Account Settings',
  });
  const { twoFactorGenerateQrCode, twoFactorVerifyCode } = useAuth();
  const { data } = useQuery({
    queryKey: ['2faQrCode'],
    queryFn: () => twoFactorGenerateQrCode(),
  });
  const { mutate, isError, isLoading, isSuccess } = useMutation({
    mutationFn: (code: string) => twoFactorVerifyCode(code),
  });

  return (
    <PageContainer disableGutters={false} size={'sm'}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />
      </PageHeader>

      <PageContent>
        {isSuccess ? (
          <TwoFactorRecoveryCodesForm recoveryCodes={data?.recoveryCodes} />
        ) : (
          <TwoFactorSetupForm
            onVerify={mutate}
            qrCode={data?.qrCode}
            qrSecret={data?.qrSecret}
            recoveryCodes={data?.recoveryCodes}
            isLoading={isLoading}
            error={isError}
            showRecoveryCodesStep={isSuccess}
          />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default TwoFactorSetup;
