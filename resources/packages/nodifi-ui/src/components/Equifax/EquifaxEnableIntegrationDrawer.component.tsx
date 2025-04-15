import { Box, Checkbox, FormControlLabel, Stack, Typography } from '@mui/material';
import { useState } from 'react';
import { BaseDrawerSizes, LenderResultsLogo, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { EquifaxBaseProps } from '../../types';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';

export interface EquifaxEnableIntegrationDrawerProps extends EquifaxBaseProps {
  onSave: (enabled: boolean) => void;
}

export const EquifaxEnableIntegrationDrawer = ({
  canUseEquifax = false,
  onSave,
}: EquifaxEnableIntegrationDrawerProps) => {
  const [enabled, setEnabled] = useState(canUseEquifax);
  const [, close, isOpen] = useModal(Modal.EquifaxEnableIntegrationModal);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Enable Equifax Integration'}
      onClose={() => close()}
      secondaryAction={{
        text: 'Cancel',
        onClick: () => close(),
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Enable Integration',
        onClick: () => onSave(enabled),
      }}
      size={BaseDrawerSizes.sm}
    >
      <Stack spacing={2}>
        <Box component={'img'} src={LenderResultsLogo.equifax} alt="Equifax" maxHeight={32} alignSelf={'start'} />
        <Typography>
          By enabling the Equifax report integration you agree to being charged for each report run and the individual
          report pricing.
        </Typography>
        <Typography>
          This integration can be disabled at any time from the integrations page under your user account.
        </Typography>
        <FormControlLabel
          control={<Checkbox value={enabled} checked={enabled} onChange={(_e, value) => setEnabled(value)} />}
          label="Enable Equifax integration"
        />
      </Stack>
    </BaseDrawer>
  );
};
