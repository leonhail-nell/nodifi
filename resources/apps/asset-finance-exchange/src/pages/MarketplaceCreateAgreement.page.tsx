import { Stack } from '@mui/material';
import {
  AgreementCreate,
  AgreementStatusChip,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageHeader,
  PageLoader,
  PageTitle,
  useGetReferralHubAgreement,
  useModal,
  useSendAgreementApproval,
} from '@nodifi/ui';
import { useParams } from 'react-router-dom';

export const MarketplaceCreateAgreementPage = () => {
  const { id } = useParams();
  const { data, isLoading } = useGetReferralHubAgreement(id, { useErrorBoundary: true });

  const sendAgreementApproval = useSendAgreementApproval();

  const [openError] = useModal(Modal.ErrorDialog);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false} sx={{ pt: '3vh' }}>
      <PageHeader>
        <Stack
          direction={{
            xs: 'row',
          }}
          justifyContent={'space-between'}
          alignItems={'center'}
          spacing={1}
        >
          <NavigationBack to={'../../'} />
          {data?.agreement?.status && (
            <AgreementStatusChip agreementStatus={data.agreement.status} hideTerminatedStatus />
          )}
        </Stack>
        <PageTitle title={'Manage Referral Agreement'} subtitle={data?.hub.name} />
      </PageHeader>
      <PageContainer>
        <AgreementCreate agreementData={data} />
      </PageContainer>
      {data?.canSend && (!data?.agreement?.executedAt || data?.agreement?.terminatedAt) && (
        <PageActions
          primaryAction={{
            text: 'Send for Approval',
            onClick: () =>
              sendAgreementApproval.mutate(
                { referralHub: data?.hub.id },
                { onSuccess: () => open(), onError: () => openError() }
              ),
          }}
        />
      )}
    </PageContainer>
  );
};
export default MarketplaceCreateAgreementPage;
