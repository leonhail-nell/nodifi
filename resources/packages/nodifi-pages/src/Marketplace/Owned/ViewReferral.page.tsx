import { Box, Divider, Stack, Typography, useMediaQuery } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsReferralType } from '@nodifi/types';
import { DesktopApplicationNotes, PageContainer, PageLoader, ReferralDetails, useGetReferral } from '@nodifi/ui';
import { ReactElement } from 'react';
import { Navigate, useParams } from 'react-router-dom';

const ViewReferralPage = (): ReactElement => {
  const { referralId: id } = useParams();
  const { data: referral, isLoading } = useGetReferral(id, { useErrorBoundary: true });
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('lg'));

  if (isLoading || !referral) {
    return <PageLoader isLoading />;
  }

  if (referral?.referralType === EnumsReferralType.CoPilot) {
    return <Navigate to={paths.applications.application.loanDetails.href(id)} />;
  }

  return (
    <Stack direction={'row'} divider={<Divider orientation="vertical" flexItem />} height={'100vh'}>
      <Box width={'100%'} overflow={'auto'}>
        <PageContainer size={'lg'} disableGutters={false} sx={{ paddingTop: 4 }}>
          <ReferralDetails referral={referral} showMobileRecentActivity={isMobile} />
        </PageContainer>
      </Box>

      {!isMobile && (
        <Stack flexBasis={420} spacing={2} height={'100vh'}>
          <Box paddingTop={4} paddingLeft={2} paddingRight={2}>
            <Typography variant="h3">Recent Activity</Typography>
          </Box>

          <DesktopApplicationNotes applicationId={referral.applicationGuid} />
        </Stack>
      )}
    </Stack>
  );
};

export default ViewReferralPage;
