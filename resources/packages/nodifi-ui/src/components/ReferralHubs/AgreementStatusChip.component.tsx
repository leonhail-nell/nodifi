import {
  EnumsReferralHubsReferralHubAgreementStatus,
  TypeOfEnumsReferralHubsReferralHubAgreementStatus,
} from '@/types/enums';
import { Box, Chip, Theme } from '@mui/material';
import { useCallback } from 'react';

export const AgreementStatusChip = ({
  agreementStatus,
  hideTerminatedStatus = false,
}: {
  agreementStatus?: TypeOfEnumsReferralHubsReferralHubAgreementStatus;
  hideTerminatedStatus?: boolean;
}) => {
  const statusColor = useCallback(
    (theme: Theme) => {
      switch (agreementStatus) {
        case EnumsReferralHubsReferralHubAgreementStatus.AgreementPending:
          return {
            backgroundColor: theme.palette.info.lighter,
            color: theme.palette.info.main,
          };
        case EnumsReferralHubsReferralHubAgreementStatus.AgreementTerminated:
          return {
            backgroundColor: theme.palette.error.lighter,
            color: theme.palette.error.main,
          };
        default:
          return {
            backgroundColor: theme.palette.success.lighter,
            color: theme.palette.success.main,
          };
      }
    },
    [agreementStatus]
  );

  if (hideTerminatedStatus && agreementStatus === EnumsReferralHubsReferralHubAgreementStatus.AgreementTerminated) {
    return null;
  }

  return (
    <Box>
      <Chip label={agreementStatus ?? 'Agreement Active'} size={'small'} sx={(theme) => statusColor(theme)} />
    </Box>
  );
};
