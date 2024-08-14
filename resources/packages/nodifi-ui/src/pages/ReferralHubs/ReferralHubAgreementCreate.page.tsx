import {
  AgreementDetails,
  AgreementExecuteForm,
  ErrorDialog,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  ReferralHubFees,
  SendForApprovalDialog,
} from '@/components';
import { Modal } from '@/constants';
import {
  useCurrentUser,
  useExecuteReferralHubAgreement,
  useGetReferralHubAgreement,
  useModal,
  useSendAgreementApproval,
} from '@/hooks';
import { referralHubAgreementSchema, type ReferralHubAgreementSchemaType } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Box, Chip, Stack, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferralHubAgreementCreate = () => {
  const { id } = useParams();
  const { data, isFetching } = useGetReferralHubAgreement(id);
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

  const agreementDate = useMemo(() => {
    if (data?.agreement?.executedAt) {
      return `${format(data?.agreement?.executedAt, 'do')} day of ${format(data?.agreement?.executedAt, 'MMMM yyyy')}`;
    }

    return `${format(new Date(), 'do')} day of ${format(new Date(), 'MMMM yyyy')}`;
  }, [data?.agreement?.executedAt]);

  const agreementFees = useMemo(() => {
    if (data?.agreement?.fees?.length && data.agreement.fees.length > 1) {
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
          {data?.agreement?.executedAt && (
            <Chip
              label={'Agreement Active'}
              sx={(theme) => ({
                backgroundColor: theme.palette.success.lighter,
                color: theme.palette.success.main,
              })}
            />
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
        <Stack spacing={2} my={2}>
          <ReferralHubFees fees={agreementFees} />
        </Stack>
        <Stack spacing={1} my={2}>
          <Typography variant={'h4'} sx={{ marginBottom: 2 }}>
            {data?.terms.name}
          </Typography>
          <Box sx={{ marginBottom: 1 }}>
            <Typography>
              <b>THIS AGREEMENT</b> is made on the {agreementDate}
            </Typography>
            <Typography>
              <b>BETWEEN:</b> The Referrer names in Item 1 of Schedule 1 ("<b>Referrer</b>")
            </Typography>
            <Typography>
              <b>AND:</b> The Loan Writer named in Item 2 of Schedule 1 ("<b>Loan Writer</b>")
            </Typography>
            <Typography>
              <b>
                AND: Loan Market Group Asset Finance Pty Ltd ATF Loan Market Group Asset finance Unit Trust ABN 56 756
                881 314 ("LMG")
              </b>
            </Typography>
          </Box>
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
            hideExecuteForm={!data?.canExecute || !!data?.agreement?.executedAt}
            onExecute={handleExecute}
          />

          <AgreementDetails
            name={data?.agreement?.executedBy?.name}
            email={data?.agreement?.executedBy?.email}
            executedAt={data?.agreement?.executedAt}
          />
        </Stack>
      </PageContent>
      {data?.canSend && !data?.agreement?.executedAt && (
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
        title={'Can not send agreement'}
        description={
          'No principal partners exist to send this agreement to. Please ensure you have a principal setup prior to sending an agreement.'
        }
      />
    </PageContainer>
  );
};
