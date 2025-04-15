import { Stack, Typography } from '@mui/material';
import { BaseDialog, BaseDialogProps } from '../common/BaseDialog/BaseDialog.component';

export interface AgreementUpdateDialogProps extends BaseDialogProps {
  title: string;
  onClose: () => void;
  onSendAgreement: () => void;
}

export const AgreementUpdateDialog = ({
  title,
  onClose,
  onSendAgreement,
  actions,
  ...rest
}: AgreementUpdateDialogProps) => {
  return (
    <BaseDialog
      actions={actions}
      onClose={onClose}
      title={title}
      primaryAction={{
        text: 'Send Agreement',
        onClick: onSendAgreement,
        buttonProps: {
          variant: 'text',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: onClose,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      {...rest}
    >
      <Stack spacing={2}>
        <Typography>
          The existing referral agreement will be terminated and the principal of the referral partner will be notified
          of these changes.
        </Typography>
        <Typography>
          Please note, no new referrals from this partner can be sent until the new agreement is approved is approved by
          their principal.
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
