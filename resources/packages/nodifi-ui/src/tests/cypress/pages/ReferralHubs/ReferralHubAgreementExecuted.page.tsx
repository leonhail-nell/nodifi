import { Stack } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AgreementExecuted,
  AgreementStatusChip,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../../../components';
import { useGetReferralHubAgreement } from '../../../../hooks';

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
        <AgreementExecuted
          logoPath={data?.hub?.logoPath ?? ''}
          hubName={data?.hub.name}
          onViewAgreement={() => navigate('../agreement')}
        />
      </PageContent>
    </PageContainer>
  );
};
