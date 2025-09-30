import { Stack } from '@mui/material';
import { useParams } from 'react-router-dom';
import {
  AgreementCreate,
  AgreementStatusChip,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../../../components';
import { Modal } from '../../../../constants';
import { useGetReferralHubAgreement, useModal, useSendAgreementApproval } from '../../../../hooks';

export const ReferralHubAgreementCreate = () => {
  const { id } = useParams();
  const { data, isLoading } = useGetReferralHubAgreement(id, { useErrorBoundary: true });

  const sendAgreementApproval = useSendAgreementApproval();

  const [openError] = useModal(Modal.ErrorDialog);

  if (isLoading) {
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
          <NavigationBack to={'../../'} />
          {data?.agreement?.status && (
            <AgreementStatusChip agreementStatus={data.agreement.status} hideTerminatedStatus />
          )}
        </Stack>
        <PageTitle title={'Manage Referral Agreement'} subtitle={data?.hub.name} />
      </PageHeader>
      <PageContent>
        <AgreementCreate agreementData={data} />
      </PageContent>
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
