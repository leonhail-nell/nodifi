import { NavigationBack, PageContainer, PageContent, PageHeader, PageLoader, PageTitle } from '@/components';
import { useGetReferralHubAgreement } from '@/hooks';
import { Box, Button, Chip, Stack, Typography } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferralHubAgreementExecuted = () => {
  const { id } = useParams();
  const { data, isFetching } = useGetReferralHubAgreement(id, { useErrorBoundary: true });

  const navigate = useNavigate();

  if (!isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <Stack
          direction={{
            md: 'row',
            xs: 'column',
          }}
          justifyContent={'space-between'}
          alignItems={'center'}
          spacing={1}
        >
          <NavigationBack buttonProps={{ onClick: () => navigate('../../') }} />
          <Chip
            label={'Agreement Active'}
            sx={(theme) => ({
              backgroundColor: theme.palette.success.lighter,
              color: theme.palette.success.main,
            })}
          />
        </Stack>
        <PageTitle title={'Referral Agreement'} subtitle={data?.hub.name} />
      </PageHeader>

      <PageContent>
        <Stack spacing={6} alignItems={'start'} my={2}>
          <Box
            component={'img'}
            maxHeight={40}
            src={data?.hub.logoPath || ''}
            alt={`referralHub-${data?.hub.name}`}
            loading={'lazy'}
          />
          <Stack spacing={1}>
            <Typography variant={'h4'}>Your referral agreement with {data?.hub.name} has been activated.</Typography>
            This destination is now available when creating a new referral.
          </Stack>
          <Button variant={'contained'} color={'primary'} size={'large'} onClick={() => navigate('../agreement')}>
            View Agreement
          </Button>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
