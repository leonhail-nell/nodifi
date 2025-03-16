import { PageLoader } from '@/components';
import { useGetReferral } from '@/hooks';
import { ViewReferral } from '@/pages';
import { EnumsReferralType } from '@/types/enums';
import { Navigate, useParams } from 'react-router-dom';

export const ReferralLoader = () => {
  const { referralId: id } = useParams();
  const { data: referral, isLoading } = useGetReferral(id, { useErrorBoundary: true });

  if (isLoading || !referral) {
    return <PageLoader isLoading />;
  }

  return referral?.referralType === EnumsReferralType.CoPilot ? (
    <Navigate to={`/v2/applications/${id}/loan-details`} />
  ) : (
    <ViewReferral referral={referral} />
  );
};
