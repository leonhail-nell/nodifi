import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { Box, Button, Chip, Stack, Typography } from '@mui/material';
import { marketplace as paths } from '@nodifi/paths/shared/marketplace.paths';
import { EnumsReferralHubsReferralHubAgreementStatus } from '@nodifi/types';
import {
  AgreementDetails,
  AgreementStatusChip,
  DeleteDialog,
  Modal,
  NavigationBack,
  PageContainer,
  PageContent,
  PageContentActions,
  PageHeader,
  PageLoader,
  PageTitle,
  ReferralHubFees,
  useCurrentUser,
  useGetOwnedReferralHubAgreement,
  useModal,
  useNotifications,
  useTerminateAgreement,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router';

const ReferralHubAgreementDetails = () => {
  const { id } = useParams();
  const { isMyCRM } = useCurrentUser();
  const { addNotification } = useNotifications();
  const { data, isFetching } = useGetOwnedReferralHubAgreement(id, { throwOnError: true });
  const { mutate: terminateAgreement, isPending: terminating } = useTerminateAgreement();

  const navigate = useNavigate();

  const [setOpen, setClose, isOpen] = useModal(Modal.TerminateAgreementDialog);

  const handleTerminate = useCallback(() => {
    setClose();
    terminateAgreement(
      {
        id: id,
      },
      {
        onSuccess: () => {
          addNotification({
            description: 'Agreement terminated successfully',
            severity: 'success',
          });
          navigate(paths.marketplace.owned.href());
        },
        onError: () =>
          addNotification({
            title: 'Unable to Terminate',
            severity: 'error',
          }),
      }
    );
  }, [setClose, terminateAgreement, id, navigate, addNotification]);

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
              <NavigationBack
                buttonProps={{ onClick: () => navigate(paths.marketplace.owned.href()) }}
                hide={isMyCRM}
              />
              {data?.agreement?.executedAt && <AgreementStatusChip agreementStatus={data.agreement.status} />}
            </Stack>
          }
          title="Manage Referral Agreement"
          subtitle={data?.hub.name}
        />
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
              {data?.hub.loanTypes.map((loanType) => (
                <Chip key={loanType} label={loanType} size={'small'} />
              ))}
            </Stack>
          </Stack>
        </Stack>

        {data?.agreement?.status === EnumsReferralHubsReferralHubAgreementStatus.AgreementActive && (
          <PageContentActions>
            <Button variant={'contained'} color={'primary'} onClick={() => navigate(`../${id}/agreement-update`)}>
              Change Agreement
            </Button>
            {data.agreement?.documentUrl && (
              <Button
                variant={'light'}
                color={'primary'}
                startIcon={<DownloadOutlined />}
                component={'a'}
                href={data.agreement?.documentUrl}
                target={'_blank'}
              >
                Download Agreement
              </Button>
            )}
          </PageContentActions>
        )}

        {data?.agreement?.fees && (
          <Stack spacing={1} my={2}>
            <Typography variant={'h4'}>Referral Fees Paid</Typography>
            <ReferralHubFees fees={data.agreement.fees} />
          </Stack>
        )}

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

        {data?.agreement?.status !== EnumsReferralHubsReferralHubAgreementStatus.AgreementTerminated ? (
          <Stack justifyContent={'center'} alignItems={'end'}>
            <Button variant={'contained'} color={'error'} loading={terminating} onClick={setOpen}>
              Terminate Agreement
            </Button>
          </Stack>
        ) : null}

        <DeleteDialog
          title={'Terminate Agreement?'}
          primaryActionText={'Terminate Agreement'}
          onCancel={setClose}
          onClose={setClose}
          onDelete={handleTerminate}
          open={isOpen}
        >
          <Stack spacing={2}>
            <Typography>
              The agreement partner will be notified of the agreement termination and will be unable to be send/receive
              referrals.
            </Typography>
          </Stack>
        </DeleteDialog>
      </PageContent>
    </PageContainer>
  );
};

export default ReferralHubAgreementDetails;
