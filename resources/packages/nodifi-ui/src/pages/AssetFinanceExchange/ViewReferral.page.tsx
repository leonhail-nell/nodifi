import { PageContainer, PageContent, PageLoader, ReferralDetails } from '@/components';
import { ApplicationLayoutEvent } from '@/constants';
import { useCurrentUser, useGetReferral } from '@/hooks';
import { useAuthTokenContext } from '@/providers';
import { EnumsReferralType } from '@/types/enums';
import { ReactElement, useEffect, useMemo } from 'react';
import { useParams } from 'react-router-dom';

export const ViewReferral = (): ReactElement => {
  const { authToken } = useAuthTokenContext();
  const { referralId } = useParams();
  const { data: referral, isSuccess } = useGetReferral(referralId, { useErrorBoundary: true });
  const { data: current, isFetching: isUserFetching } = useCurrentUser();

  const coPilotSource = useMemo(() => {
    const query = new URLSearchParams();
    query.set('app', referral?.applicationGuid ?? '');
    query.set('access_token', authToken ?? '');
    query.set('embed', 'asset-finance-exchange');

    const userGroup = current?.user.defaultGroup?.slug ?? 'nodifi';
    const baseUrl = `${current?.tenant.nodifiCloudUrl ?? ''}/${userGroup}/applications/b2b-landing`;

    return baseUrl + '?' + query.toString();
  }, [current, referral?.applicationGuid, authToken]);

  useEffect(() => {
    if (referral?.referralType === EnumsReferralType.CoPilot) {
      dispatchEvent(new Event(ApplicationLayoutEvent.HideNavigation));
    }
  }, [isSuccess, referral?.referralType]);

  if (!referral || isUserFetching) return <PageLoader isLoading />;

  return referral?.referralType === EnumsReferralType.CoPilot ? (
    <iframe width={'100%'} height={'100%'} src={coPilotSource} title={'LMG Asset Finance Co-Pilot Referral'} />
  ) : (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageContent>
        <ReferralDetails referral={referral} />
      </PageContent>
    </PageContainer>
  );
};
