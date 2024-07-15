import {
  AgreementDetails,
  AgreementExecuteForm,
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
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferralHubAgreementCreate = () => {
  const { id } = useParams();
  const { data, isFetching } = useGetReferralHubAgreement(id);
  const executeAgreement = useExecuteReferralHubAgreement();
  const sendAgreementApproval = useSendAgreementApproval();
  const { data: userData } = useCurrentUser();

  const [open, close, isOpen] = useModal(Modal.SendAgreementApproval);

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

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack buttonProps={{ onClick: () => navigate('../../') }} />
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
          <ReferralHubFees fees={data?.hub?.fees} />
        </Stack>
        <Stack spacing={1} my={2}>
          <Typography variant={'h4'}>{data?.terms.name}</Typography>
          {data?.terms.content}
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

      {data?.canSend && (
        <PageActions
          primaryAction={{
            text: 'Send for Approval',
            onClick: () => sendAgreementApproval.mutate({ referralHub: data?.hub.id }, { onSettled: () => open() }),
          }}
        />
      )}

      <SendForApprovalDialog isOpen={isOpen} onClose={handleClose} />
    </PageContainer>
  );
};
