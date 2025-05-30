import { EnumsReferralType } from '@nodifi/types';
import { PageContainer, PageContent, PageLoader, ReferralDetails, useGetReferral } from '@nodifi/ui';
import { ReactElement } from 'react';
import { Navigate, useParams } from 'react-router-dom';

const ViewReferralPage = (): ReactElement => {
  const { referralId: id } = useParams();
  const { data: referral, isLoading } = useGetReferral(id, { useErrorBoundary: true });

  if (isLoading || !referral) {
    return <PageLoader isLoading />;
  }

  if (referral?.referralType === EnumsReferralType.CoPilot) {
    return <Navigate to={`/v2/applications/${id}/loan-details`} />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false} sx={{ pt: '3vh' }}>
      <PageContent>
        <ReferralDetails referral={referral} />
      </PageContent>
    </PageContainer>
  );
};

export default ViewReferralPage;
