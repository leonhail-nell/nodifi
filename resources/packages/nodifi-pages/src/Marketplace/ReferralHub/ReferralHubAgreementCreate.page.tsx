import { Stack } from '@mui/material';
import { marketplace as paths } from '@nodifi/paths/shared/marketplace.paths';
import {
  AgreementCreate,
  AgreementStatusChip,
  Modal,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useGetReferralHubAgreement,
  useModal,
  useNotifications,
  useSendAgreementApproval,
} from '@nodifi/ui';
import { useParams } from 'react-router';

const ReferralHubAgreementCreate = () => {
  const { id } = useParams();
  const { addNotification } = useNotifications();
  const { data, isLoading } = useGetReferralHubAgreement(id, { throwOnError: true });

  const sendAgreementApproval = useSendAgreementApproval();

  const [openError] = useModal(Modal.ErrorDialog);

  if (isLoading) {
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
              <NavigationBack to={paths.marketplace.href()} />
              {data?.agreement?.status && (
                <AgreementStatusChip agreementStatus={data.agreement.status} hideTerminatedStatus />
              )}
            </Stack>
          }
          title={'Manage Referral Agreement'}
          subtitle={data?.hub.name}
        />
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
                {
                  onSuccess: () =>
                    addNotification({
                      title: 'Sent pending agreement for approval.',
                      severity: 'success',
                    }),
                  onError: () => openError(),
                }
              ),
          }}
        />
      )}
    </PageContainer>
  );
};

export default ReferralHubAgreementCreate;
