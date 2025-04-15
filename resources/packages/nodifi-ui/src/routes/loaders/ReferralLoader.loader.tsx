import { EnumsReferralType } from '@nodifi/types';
import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../components';
import { ApplicationLayoutEvent } from '../../constants';
import { useGetReferral } from '../../hooks';
import { ViewReferral } from '../../pages';

export const ReferralLoader = () => {
  const { referralId: id } = useParams();
  const { data: referral, isLoading } = useGetReferral(id, { useErrorBoundary: true });

  if (isLoading || !referral) {
    return <PageLoader isLoading />;
  }

  if (referral?.referralType === EnumsReferralType.CoPilot) {
    dispatchEvent(new Event(ApplicationLayoutEvent.HideNavigation));
    return <Navigate to={`/v2/applications/${id}/loan-details`} />;
  }

  return <ViewReferral referral={referral} />;
};
