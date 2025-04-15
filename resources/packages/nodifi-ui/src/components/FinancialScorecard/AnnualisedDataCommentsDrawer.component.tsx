import { Stack, Typography } from '@mui/material';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { AnnualisedDataCommentsFields } from './AnnualisedDataCommentsFields.component';

export interface AnnualisedDataCommentsDrawerProps {
  isOpen: boolean;
  onClose: () => void;
  currentPeriodIndex: number;
}

export const AnnualisedDataCommentsDrawer = ({
  isOpen,
  onClose,
  currentPeriodIndex,
}: AnnualisedDataCommentsDrawerProps) => {
  return (
    <BaseDrawer
      data-testid={'annualised-commentary-drawer'}
      open={isOpen}
      title={'Annualised Data Commentary'}
      onClose={onClose}
      primaryAction={{
        text: 'Close',
        buttonProps: {
          variant: 'light',
        },
        onClick: onClose,
      }}
    >
      <Stack spacing={2}>
        <Typography variant="h3">P&L Annualisation Commentary</Typography>
        <AnnualisedDataCommentsFields currentPeriodIndex={currentPeriodIndex} />
      </Stack>
    </BaseDrawer>
  );
};
