import { Stack } from '@mui/material';
import { marketplace as paths } from '@nodifi/paths/shared/marketplace.paths';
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
import { useNavigate, useParams } from 'react-router';

const ReferralHubAgreementExecuted = () => {
  const { id } = useParams();
  const { data, isFetching } = useGetReferralHubAgreement(id, { throwOnError: true });

  const navigate = useNavigate();

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <Stack
              direction={{
                xs: 'row',
              }}
              justifyContent={'space-between'}
              alignItems={'center'}
              spacing={1}
            >
              <NavigationBack buttonProps={{ onClick: () => navigate(paths.marketplace.href()) }} />
              <AgreementStatusChip />
            </Stack>
          }
          title={'Referral Agreement'}
          subtitle={data?.hub.name}
        />
      </PageHeader>

      <PageContent>
        <AgreementExecuted
          logoPath={data?.hub?.logoPath ?? ''}
          hubName={data?.hub.name}
          onViewAgreement={() => navigate(paths.marketplace.owned.agreement.href(data?.agreement?.id))}
        />
      </PageContent>
    </PageContainer>
  );
};

export default ReferralHubAgreementExecuted;
