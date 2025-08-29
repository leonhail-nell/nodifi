import { zodResolver } from '@hookform/resolvers/zod';
import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { Box, Button, Chip, Stack, Typography } from '@mui/material';
import { EnumsReferralHubsReferralHubAgreementStatus } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { Modal } from '../../constants';
import { useCurrentUser, useExecuteReferralHubAgreement, useModal } from '../../hooks';
import { ReferralHubAgreementSchemaType, referralHubAgreementSchema } from '../../schemas';
import { ErrorDialog } from '../common/ErrorDialog.component';
import { PageContentActions } from '../common/Page/PageContentActions.component';
import { AgreementDetails } from './AgreementDetails.component';
import { AgreementExecuteForm } from './AgreementExecuteForm.component';
import { ReferralHubFees } from './ReferralHubFees.component';
import { SendForApprovalDialog } from './SendForApprovalDialog.component';

interface AgreementCreateProps {
  agreementData?: App.ReferralHubs.Data.ReferralHubAgreementMetaData;
}

export const AgreementCreate = ({ agreementData }: AgreementCreateProps) => {
  const [, close, isOpen] = useModal(Modal.SendAgreementApproval);
  const [, closeError, isErrorOpen] = useModal(Modal.ErrorDialog);
  const navigate = useNavigate();

  const { data: userData } = useCurrentUser();
  const { mutate } = useExecuteReferralHubAgreement();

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
    return mutate(
      { referralHub: agreementData?.hub.id },
      {
        onSuccess: () => navigate('../executed'),
      }
    );
  }, [agreementData?.hub.id, mutate, navigate]);

  const agreementFees = useMemo(() => {
    if (
      agreementData?.agreement?.fees &&
      agreementData?.agreement?.status !== EnumsReferralHubsReferralHubAgreementStatus.AgreementTerminated
    ) {
      return agreementData.agreement.fees;
    }

    return agreementData?.hub?.fees;
  }, [agreementData]);

  return (
    <>
      <Stack spacing={2} alignItems={'start'} my={2}>
        <Box
          component="img"
          maxHeight={40}
          src={agreementData?.hub.logoPath || ''}
          alt={`referralHub-${agreementData?.hub.name}`}
          loading="lazy"
        />
        <Stack spacing={1}>
          <Typography variant={'h6'}>Application Types Supported</Typography>
          <Stack direction={'row'} spacing={1}>
            {agreementData?.hub.loanTypes.map((loanType) => (
              <Chip key={loanType} label={loanType} size={'small'} />
            ))}
          </Stack>
        </Stack>
      </Stack>
      {agreementData?.agreement?.documentUrl && (
        <PageContentActions>
          <Button
            variant={'light'}
            color={'primary'}
            startIcon={<DownloadOutlined />}
            component={'a'}
            href={agreementData?.agreement?.documentUrl}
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
          {agreementData?.terms.name}
        </Typography>
        <Box
          dangerouslySetInnerHTML={{ __html: agreementData?.terms.content ?? '' }}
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
          hideExecuteForm={
            !agreementData?.canExecute ||
            (!!agreementData?.agreement?.executedAt && !agreementData?.agreement?.terminatedAt)
          }
          onExecute={handleExecute}
        />

        {!agreementData?.agreement?.terminatedAt && (
          <AgreementDetails
            name={agreementData?.agreement?.executedBy?.name}
            email={agreementData?.agreement?.executedBy?.email}
            executedAt={agreementData?.agreement?.executedAt}
          />
        )}
      </Stack>

      <SendForApprovalDialog isOpen={isOpen} onClose={handleClose} />
      <ErrorDialog
        open={isErrorOpen}
        onClose={closeError}
        title={'Agreement Not Sent'}
        description={
          'There are no users within your organisation who have permission to sign off on referral agreements. Please contact support to get this error resolved.'
        }
      />
    </>
  );
};
