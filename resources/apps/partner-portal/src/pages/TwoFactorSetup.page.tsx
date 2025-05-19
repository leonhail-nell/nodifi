import { paths } from '@/routes';
import { useAuth } from '@nodifi/auth';
import { TwoFactorSetupForm } from '@nodifi/ui';
import { useMutation, useQuery } from '@tanstack/react-query';

const TwoFactorSetup = () => {
  const { twoFactorGenerateQrCode, twoFactorVerifyCode } = useAuth();
  const { data } = useQuery({
    queryKey: ['2faQrCode'],
    queryFn: () => twoFactorGenerateQrCode(),
  });
  const { mutate, isError, isLoading, isSuccess } = useMutation({
    mutationFn: (code: string) => twoFactorVerifyCode(code),
  });

  return (
    <TwoFactorSetupForm
      onVerify={mutate}
      qrCode={data?.qrCode}
      recoveryCodes={data?.recoveryCodes}
      backToLoginPath={paths.home.path}
      isLoading={isLoading}
      error={isError}
      showRecoveryCodesStep={isSuccess}
      brandLogo={`${import.meta.env.VITE_S3_URL}/img/lmg-asset-finance.svg`}
    />
  );
};

export default TwoFactorSetup;
