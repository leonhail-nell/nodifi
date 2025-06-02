import { Box, Divider, Stack, Typography, useMediaQuery } from '@mui/material';
import { DesktopApplicationNotes, PageContainer, PageLoader, ReferralDetails, useGetReferral } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const ViewReferral = () => {
  const { referralId } = useParams();
  const { data: referral, isSuccess } = useGetReferral(referralId, { useErrorBoundary: true });
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('md'));

  if (!isSuccess || !referralId) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack direction={'row'} divider={<Divider orientation="vertical" flexItem />} height={'100%'}>
      <PageContainer size={'lg'} disableGutters={false} sx={{ paddingTop: 4 }}>
        <ReferralDetails applicationId={referralId} referral={referral} hideSubmittedTo showRecentActivity={isMobile} />
      </PageContainer>

      {!isMobile && (
        <Stack flexBasis={420} spacing={2} height={'100vh'}>
          <Box paddingTop={4} paddingLeft={2} paddingRight={2}>
            <Typography variant="h3">Recent Activity</Typography>
          </Box>

          <DesktopApplicationNotes applicationId={referralId} />
        </Stack>
      )}
    </Stack>
  );
};

export default ViewReferral;
