import { nodifiLogos } from '@/constants';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { AuthContainer, PageTitleMeta, TwoFactorRecoveryCodesForm } from '@nodifi/ui';
import { Navigate, useLocation } from 'react-router-dom';

const TwoFactorRecoveryCodesConfirmationPage = () => {
  const location = useLocation();

  if (!location.state?.recoveryCodes) {
    return <Navigate to={paths.applications.href()} replace />;
  }

  return (
    <>
      <PageTitleMeta>
        <title>Recovery Codes Confirmation</title>
      </PageTitleMeta>

      <AuthContainer brandLogo={nodifiLogos.large.dark}>
        <TwoFactorRecoveryCodesForm recoveryCodes={location.state?.recoveryCodes} />
      </AuthContainer>
    </>
  );
};

export default TwoFactorRecoveryCodesConfirmationPage;
