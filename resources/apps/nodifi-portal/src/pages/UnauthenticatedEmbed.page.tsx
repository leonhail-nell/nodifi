import WarningAmber from '@mui/icons-material/WarningAmber';
import { Stack, Typography } from '@mui/material';
import { PageContainer, PageContent, PageTitleMeta } from '@nodifi/ui';

const UnauthenticatedEmbedPage = () => {
  return (
    <PageContainer>
      <PageTitleMeta>
        <title>Session Expired</title>
      </PageTitleMeta>

      <PageContent alignContent={'center'}>
        <Stack
          justifyContent={'center'}
          alignItems={'flex-start'}
          height={'100vh'}
          maxWidth={480}
          mx={'auto'}
          spacing={2}
        >
          <Stack direction={'row'} spacing={2} alignItems={'center'}>
            <WarningAmber color={'warning'} />

            <Typography color={'warning'} variant={'h5'}>
              Session Expired
            </Typography>
          </Stack>

          <Typography>
            For your security, your session has timed out due to inactivity. Please re-open or refresh the tab to
            continue.
          </Typography>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};

export default UnauthenticatedEmbedPage;
