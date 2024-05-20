import { NavigationBack, PageContainer, PageContent, PageHeader, PageLoader, PageTitle } from '@/components';
import { useGetReferralHub } from '@/hooks';
import { Box, Chip, Stack, Typography } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferralHubAgreementCreate = () => {
  const { id } = useParams();
  const { data, isFetching } = useGetReferralHub(id);
  const navigate = useNavigate();

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack buttonProps={{ onClick: () => navigate('../../') }} />
        <PageTitle title="Manage Referral Agreement" subtitle={data?.name} />
      </PageHeader>

      <PageContent>
        <Stack spacing={2} alignItems={'start'} my={2}>
          <Box
            component="img"
            maxHeight={40}
            src={data?.logoPath || ''}
            alt={`referralHub-${data?.name}`}
            loading="lazy"
          />

          <Stack spacing={1}>
            <Typography variant={'h6'}>Application Types Supported</Typography>
            <Stack direction={'row'} spacing={1}>
              {data?.loanTypes.map((loanType) => <Chip key={loanType} label={loanType} size={'small'} />)}
            </Stack>
          </Stack>
        </Stack>
        <Stack spacing={1} my={2}>
          <Typography variant={'h4'}>Referral Agreement</Typography>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
