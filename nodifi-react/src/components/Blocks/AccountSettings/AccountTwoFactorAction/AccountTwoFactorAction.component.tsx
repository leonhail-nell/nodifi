import { DeleteDialog } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { LoadingButton } from '@mui/lab';
import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';

export const AccountTwoFactorAction = ({
  isEnabled,
  loading = false,
  onEnable,
}: {
  isEnabled: boolean;
  onEnable: (value: boolean) => void;
  loading?: boolean;
}) => {
  const [open, close, isOpen] = useModal(Modal.AccountTwoFactorActionModal);

  const handleDelete = useCallback(() => {
    onEnable(false);
    close();
  }, [onEnable, close]);

  return (
    <Stack direction={'row'} justifyContent={'space-between'}>
      <Typography variant={'h6'}>Two Factor Authentication</Typography>

      {isEnabled ? (
        <LoadingButton variant={'contained'} color={'error'} loading={loading} onClick={() => open()}>
          Disable 2FA
        </LoadingButton>
      ) : (
        <LoadingButton
          variant={'contained'}
          color={'success'}
          sx={{ color: '#fff' }}
          loading={loading}
          onClick={() => onEnable(true)}
        >
          Enable 2FA
        </LoadingButton>
      )}

      <DeleteDialog
        open={isOpen}
        title={'Disable 2-Factor Authentication?'}
        primaryActionText={'Disable 2FA'}
        onDelete={handleDelete}
        onClose={() => close()}
        onCancel={() => close()}
      >
        <Stack spacing={2}>
          <Typography>By disabling 2-factor authentication your account will be less secure.</Typography>
          <Typography>Authentication and recovery codes will be deleted and re-created if re-enabled.</Typography>
        </Stack>
      </DeleteDialog>
    </Stack>
  );
};
