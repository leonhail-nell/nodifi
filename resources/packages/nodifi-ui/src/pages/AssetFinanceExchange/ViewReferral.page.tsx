import { PageContainer, PageContent, PageLoader, ReferralDetails } from '@/components';
import { useCurrentUser, useGetReferral } from '@/hooks';
import { EnumsReferralType } from '@/types/enums';
import { ReactElement } from 'react';
import { useParams } from 'react-router-dom';

export const ViewReferral = (): ReactElement => {
  const { referralId } = useParams();
  const { data: referral } = useGetReferral(referralId, { useErrorBoundary: true });
  const { data: current, isFetching: isUserFetching } = useCurrentUser();

  if (!referral || isUserFetching) return <PageLoader isLoading />;

  return referral?.referralType === EnumsReferralType.CoPilot ? (
    <iframe
      width={'100%'}
      height={'100%'}
      src={`${current?.tenant.nodifiDataUrl}/applications/b2b?app=${referral.applicationGuid}`}
      title={'LMG Asset Finance Co-Pilot Referral'}
    />
  ) : (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageContent>
        <ReferralDetails referral={referral} />
      </PageContent>
    </PageContainer>
  );
};
