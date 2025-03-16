import { PageContainer, PageContent, ReferralDetails } from '@/components';
import { ReactElement } from 'react';

export const ViewReferral = ({
  referral,
}: {
  referral: App.PartnerPortal.Referrals.Data.Responses.ReferralData;
}): ReactElement => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageContent>
        <ReferralDetails referral={referral} />
      </PageContent>
    </PageContainer>
  );
};
