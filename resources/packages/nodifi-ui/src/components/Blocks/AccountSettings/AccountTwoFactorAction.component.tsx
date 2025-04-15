import { Button, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { DeleteDialog } from '../../common/DeleteDialog.component';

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
        <Button variant={'contained'} color={'error'} loading={loading} onClick={() => open()}>
          Disable 2FA
        </Button>
      ) : (
        <Button
          variant={'contained'}
          color={'success'}
          sx={{ color: '#fff' }}
          loading={loading}
          onClick={() => onEnable(true)}
        >
          Enable 2FA
        </Button>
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
