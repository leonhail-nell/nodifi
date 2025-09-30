import { EnumsReferralType } from '@nodifi/types';
import { ReactElement } from 'react';
import { Navigate, useParams } from 'react-router-dom';
import { PageContainer, PageContent, PageLoader, ReferralDetails } from '../../../../components';
import { ApplicationLayoutEvent } from '../../../../constants';
import { useGetReferral } from '../../../../hooks';

export const ViewReferral = (): ReactElement => {
  const { referralId: id } = useParams();
  const { data: referral, isLoading } = useGetReferral(id, { useErrorBoundary: true });

  if (isLoading || !referral) {
    return <PageLoader isLoading />;
  }

  if (referral?.referralType === EnumsReferralType.CoPilot) {
    dispatchEvent(new Event(ApplicationLayoutEvent.HideNavigation));
    return <Navigate to={`/v2/applications/${id}/loan-details`} />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageContent>
        <ReferralDetails referral={referral} />
      </PageContent>
    </PageContainer>
  );
};
