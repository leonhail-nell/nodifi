import { zodResolver } from '@hookform/resolvers/zod';
import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { Box, Button, Chip, Stack, Typography } from '@mui/material';
import { EnumsReferralHubsReferralHubAgreementStatus } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AgreementDetails,
  AgreementExecuteForm,
  AgreementStatusChip,
  ErrorDialog,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageContentActions,
  PageHeader,
  PageLoader,
  PageTitle,
  ReferralHubFees,
  SendForApprovalDialog,
} from '../../components';
import { Modal } from '../../constants';
import {
  useCurrentUser,
  useExecuteReferralHubAgreement,
  useGetReferralHubAgreement,
  useModal,
  useSendAgreementApproval,
} from '../../hooks';
import { referralHubAgreementSchema, type ReferralHubAgreementSchemaType } from '../../schemas';
export const ReferralHubAgreementCreate = () => {
  const { id } = useParams();
  const { data, isFetching } = useGetReferralHubAgreement(id, { useErrorBoundary: true });
  const executeAgreement = useExecuteReferralHubAgreement();
  const sendAgreementApproval = useSendAgreementApproval();
  const { data: userData } = useCurrentUser();

  const [open, close, isOpen] = useModal(Modal.SendAgreementApproval);
  const [openError, closeError, isErrorOpen] = useModal(Modal.ErrorDialog);

  const navigate = useNavigate();

  const methods = useForm<ReferralHubAgreementSchemaType>({
    resolver: zodResolver(referralHubAgreementSchema),
    defaultValues: {
      accept: false,
    },
  });

  const { watch, control } = methods;

  const acceptWatch = watch('accept');

  const handleClose = useCallback(() => {
    close();
    navigate('../../');
  }, [close, navigate]);

  const handleExecute = useCallback(() => {
    executeAgreement.mutate({ referralHub: data?.hub.id }, { onSuccess: () => navigate('../executed') });
  }, [data?.hub.id, executeAgreement, navigate]);

  const agreementFees = useMemo(() => {
    if (
      data?.agreement?.fees &&
      data?.agreement?.status !== EnumsReferralHubsReferralHubAgreementStatus.AgreementTerminated
    ) {
      return data.agreement.fees;
    }

    return data?.hub?.fees;
  }, [data]);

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
          <NavigationBack to={'../../'} />
          {data?.agreement?.status && (
            <AgreementStatusChip agreementStatus={data.agreement.status} hideTerminatedStatus />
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
        {data?.agreement?.documentUrl && (
          <PageContentActions>
            <Button
              variant={'light'}
              color={'primary'}
              startIcon={<DownloadOutlined />}
              component={'a'}
              href={data?.agreement?.documentUrl}
              target={'_blank'}
            >
              Download Agreement
            </Button>
          </PageContentActions>
        )}
        <Stack spacing={2} my={2}>
          <ReferralHubFees fees={agreementFees} />
        </Stack>
        <Stack spacing={1} my={2}>
          <Typography variant={'h4'} sx={{ marginBottom: 2 }}>
            {data?.terms.name}
          </Typography>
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

          <AgreementExecuteForm
            name={userData?.user.name}
            email={userData?.user.email}
            methods={methods}
            control={control}
            disabled={acceptWatch}
            hideExecuteForm={!data?.canExecute || (!!data?.agreement?.executedAt && !data?.agreement?.terminatedAt)}
            onExecute={handleExecute}
          />

          {!data?.agreement?.terminatedAt && (
            <AgreementDetails
              name={data?.agreement?.executedBy?.name}
              email={data?.agreement?.executedBy?.email}
              executedAt={data?.agreement?.executedAt}
            />
          )}
        </Stack>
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
      <SendForApprovalDialog isOpen={isOpen} onClose={handleClose} />
      <ErrorDialog
        open={isErrorOpen}
        onClose={closeError}
        title={'Agreement Not Sent'}
        description={
          'There are no users within your organisation who have permission to sign off on referral agreements. Please contact support to get this error resolved.'
        }
      />
    </PageContainer>
  );
};
