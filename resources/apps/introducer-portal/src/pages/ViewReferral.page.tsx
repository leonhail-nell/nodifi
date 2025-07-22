import { Box, Divider, Stack, Typography, useMediaQuery } from '@mui/material';
import { DesktopApplicationNotes, PageContainer, PageLoader, ReferralDetails, useGetReferral } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const ViewReferral = () => {
  const { referralId } = useParams();
  const { data: referral, isSuccess } = useGetReferral(referralId, { useErrorBoundary: true });
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('md'));

  if (!isSuccess) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack direction={'row'} divider={<Divider orientation="vertical" flexItem />} height={'100vh'}>
      <Box width={'100%'} overflow={'auto'}>
        <PageContainer size={'lg'} disableGutters={false} sx={{ paddingTop: 4 }}>
          <ReferralDetails referral={referral} hideSubmittedTo showMobileRecentActivity={isMobile} />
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

export default ViewReferral;
