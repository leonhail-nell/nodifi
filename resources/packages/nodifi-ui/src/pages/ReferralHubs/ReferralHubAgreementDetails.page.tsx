import {
  AgreementDetails,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '@/components';
import { useGetOwnedReferralHubAgreement } from '@/hooks';
import { Box, Chip, Stack, Typography } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferralHubAgreementDetails = () => {
  const { id } = useParams();
  const { data, isFetching } = useGetOwnedReferralHubAgreement(id, { useErrorBoundary: true });

  const navigate = useNavigate();

  if (isFetching) {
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
          <NavigationBack buttonProps={{ onClick: () => navigate('../') }} />
          {data?.agreement?.executedAt && (
            <Chip
              label={'Agreement Active'}
              sx={(theme) => ({
                backgroundColor: theme.palette.success.lighter,
                color: theme.palette.success.main,
              })}
            />
          )}
        </Stack>
        <PageTitle title="Manage Referral Agreement" subtitle={data?.hub.name} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2} alignItems={'start'} my={2}>
          <Box
            component="img"
            maxHeight={40}
            src={data?.hub.logoPath || ''}
            alt={`referralHub-${data?.hub.name}`}
            loading="lazy"
          />
          <Stack spacing={1}>
            <Typography variant={'h6'}>Application Types Supported</Typography>
            <Stack direction={'row'} spacing={1}>
              {data?.hub.loanTypes.map((loanType) => <Chip key={loanType} label={loanType} size={'small'} />)}
            </Stack>
          </Stack>
        </Stack>
        <Stack spacing={1} my={2}>
          <Typography variant={'h4'}>{data?.terms.name}</Typography>
          {data?.terms.content}
        </Stack>
        <Stack spacing={1} my={2}>
          <Typography variant={'h4'}>Execute as an Agreement</Typography>
          <Typography variant={'body2'}>Referrer</Typography>

          <AgreementDetails
            name={data?.agreement?.executedBy?.name}
            email={data?.agreement?.executedBy?.email}
            executedAt={data?.agreement?.executedAt}
          />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
