import { Stack } from '@mui/material';
import {
  AgreementExecuted,
  AgreementStatusChip,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useGetReferralHubAgreement,
} from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router-dom';

const ReferralHubAgreementExecuted = () => {
  const { id } = useParams();
  const { data, isFetching } = useGetReferralHubAgreement(id, { useErrorBoundary: true });

  const navigate = useNavigate();

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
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
        <AgreementExecuted
          logoPath={data?.hub?.logoPath ?? ''}
          hubName={data?.hub.name}
          onViewAgreement={() => navigate('../agreement')}
        />
      </PageContent>
    </PageContainer>
  );
};

export default ReferralHubAgreementExecuted;
