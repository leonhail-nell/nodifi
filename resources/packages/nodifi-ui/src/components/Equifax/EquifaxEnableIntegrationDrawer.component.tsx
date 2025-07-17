import { Box, Checkbox, FormControlLabel, Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { LenderResultsLogo, Modal } from '../../constants';
import { useEquifaxEnable, useFeatureAccess, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { EquifaxBaseProps } from '../../types';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';

export const EquifaxEnableIntegrationDrawer = ({ canUseEquifax = false }: EquifaxBaseProps) => {
  const { addNotification } = useNotifications();
  const [enabled, setEnabled] = useState(canUseEquifax);
  const [, close, isOpen] = useModal(Modal.EquifaxEnableIntegrationModal);
  const { isAccessible } = useFeatureAccess();
  const { mutate: enableEquifax } = useEquifaxEnable();

  const disableUpdateEquifaxAccess = useMemo(() => {
    return !isAccessible('canViewGroups');
  }, [isAccessible]);

  const handleClose = useCallback(() => {
    setEnabled(false);
    close();
  }, [close]);

  const handleEnableEquifax = useCallback(() => {
    if (disableUpdateEquifaxAccess || !enabled) {
      return;
    }

    enableEquifax(undefined, {
      onSuccess: () => {
        handleClose();
        addNotification({
          title: 'Successfully enabled Equifax integration.',
          severity: 'success',
        });
      },
      onError: () => {
        handleClose();
        addNotification({
          title: 'Unauthorised, please ask a group owner to enable this feature.',
          severity: 'error',
        });
      },
    });
  }, [addNotification, disableUpdateEquifaxAccess, enableEquifax, enabled, handleClose]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Enable Equifax Integration'}
      onClose={handleClose}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Enable Integration',
        onClick: handleEnableEquifax,
        buttonProps: {
          disabled: disableUpdateEquifaxAccess || !enabled,
        },
      }}
    >
      <Stack spacing={2}>
        <Box component={'img'} src={LenderResultsLogo.equifax} alt="Equifax" maxHeight={32} alignSelf={'start'} />

        <Typography variant={'h4'} color={'text.secondary'}>
          This feature is not currently enabled for your account.
        </Typography>

        <Typography color={'text.secondary'}>
          To get access to Equifax reports with your portal a group owner needs to accept the terms and conditions for
          this feature. Once enabled all staff under your account will have access to run Equifax reports and access
          reports run by other users under your account.
        </Typography>

        <Typography variant={'h3'}>Enable access</Typography>
        <Typography>
          By enabling the Equifax report integration you agree to being charged for each report run and the individual
          report pricing.
        </Typography>
        <Typography>Equifax reports will be enabled for all users within your group.</Typography>
        <FormControlLabel
          control={
            <Checkbox
              value={enabled}
              checked={enabled}
              onChange={(_e, value) => setEnabled(value)}
              disabled={disableUpdateEquifaxAccess}
            />
          }
          label={'Enable Equifax integration'}
        />
      </Stack>
    </BaseDrawer>
  );
};
