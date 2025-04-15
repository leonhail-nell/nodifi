import { ReactElement } from 'react';
import { PageContainer, PageContent, ReferralDetails } from '../../components';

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
