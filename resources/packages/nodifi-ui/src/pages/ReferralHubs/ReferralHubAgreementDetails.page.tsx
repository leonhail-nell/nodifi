import {
  AgreementDetails,
  AgreementStatusChip,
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
            xs: 'row',
          }}
          justifyContent={'space-between'}
          alignItems={'center'}
          spacing={1}
        >
          <NavigationBack buttonProps={{ onClick: () => navigate('../') }} />
          {data?.agreement?.executedAt && <AgreementStatusChip />}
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
          <Box
            dangerouslySetInnerHTML={{ __html: data?.terms.content ?? '' }}
            sx={{
              '& h2': { fontWeight: 600, fontSize: '24px', color: 'text.primary', marginBottom: '4px' },
              '& strong': { fontWeight: 'bold' },
              '& ul': {
                display: 'block',
                marginTop: '1em',
                marginBottom: '1em',
                marginLeft: '0',
                marginRight: '0',
              },
              '& ol': {
                display: 'block',
                listStyleType: 'decimal',
                marginTop: '1em',
                marginBottom: '1em',
                marginLeft: '0',
                marginRight: '0',
                paddingLeft: '40px',
              },
              '& ol.type-a': {
                display: 'block',
                listStyleType: 'lower-alpha',
                marginTop: '1em',
                marginBottom: '1em',
                marginLeft: '0',
                marginRight: '0',
                paddingLeft: '40px',
              },
              '& ol.type-A': {
                display: 'block',
                listStyleType: 'upper-alpha',
                marginTop: '1em',
                marginBottom: '1em',
                marginLeft: '0',
                marginRight: '0',
                paddingLeft: '40px',
              },
              '& li': {
                display: 'list-item',
                textAlign: '-webkit-match-parent',
              },
            }}
          />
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
