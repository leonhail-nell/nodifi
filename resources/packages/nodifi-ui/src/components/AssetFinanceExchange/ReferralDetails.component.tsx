import { Stack, useMediaQuery } from '@mui/material';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { MobileApplicationNotes } from '../ApplicationNotes/MobileApplicationNotes.component';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { PageTitle } from '../common/Page/PageTitle.component';
import { ClientDetails } from './ClientDetails.component';
import { LendingRequirements } from './LendingRequirements.component';

export interface ReferralDetailsProps {
  referral: App.PartnerPortal.Referrals.Data.Responses.ReferralData;
  applicationId?: string;
  hideSubmittedTo?: boolean;
  showRecentActivity?: boolean;
}

export const ReferralDetails = ({
  referral,
  applicationId,
  hideSubmittedTo,
  showRecentActivity,
}: ReferralDetailsProps) => {
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('md'));

  const dateCreated = useMemo(() => {
    return format(new Date(referral?.createdAt), "dd/MM/yyyy 'at' h:mmaaa");
  }, [referral?.createdAt]);

  return (
    <Stack spacing={4} marginY={4}>
      <PageTitle
        title={'Referral Details'}
        subtitle={`#${referral.id}`}
        statusChip={{ label: referral.stage ?? '', props: { variant: 'info' } }}
      />

      {isMobile && showRecentActivity && applicationId && <MobileApplicationNotes applicationId={applicationId} />}

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        {!hideSubmittedTo && <KeyValue keyText={'Submitted To'} valueText={referral.submittedTo.name} />}
        <KeyValue keyText={'Submitted By'} valueText={`${referral.submittedBy.name} (${referral.submittedBy.email})`} />
        <KeyValue keyText={'Date Created'} valueText={dateCreated} />
      </LayoutGrid>

      <LendingRequirements referral={referral} />

      <ClientDetails client={referral.client} />
    </Stack>
  );
};
