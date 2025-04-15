import { Box, Button, Stack, Typography } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AgreementStatusChip,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../components';
import { useGetReferralHubAgreement } from '../../hooks';

export const ReferralHubAgreementExecuted = () => {
  const { id } = useParams();
  const { data, isFetching } = useGetReferralHubAgreement(id, { useErrorBoundary: true });

  const navigate = useNavigate();

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <Stack
          direction={{
            xs: 'row',
          }}
          justifyContent={'space-between'}
          alignItems={'center'}
          spacing={1}
        >
          <NavigationBack buttonProps={{ onClick: () => navigate('../../') }} />
          <AgreementStatusChip />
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
