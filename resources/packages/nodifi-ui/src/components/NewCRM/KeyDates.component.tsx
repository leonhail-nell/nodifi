import { Stack, Typography } from '@mui/material';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

interface KeyDatesProps {
  data: {
    createdAt: string;
    closeDate: string;
    updatedAt: string;
  };
}

export const KeyDates = ({ data }: KeyDatesProps) => {
  const { createdAt, closeDate, updatedAt } = data;

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Key Dates</Typography>
      <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <KeyValue keyText={'Created Date'} valueText={createdAt} />
        <KeyValue keyText={'Closed Date'} valueText={closeDate} />
        <KeyValue keyText={'Last Updated Date'} valueText={updatedAt} />
      </LayoutGrid>
    </Stack>
  );
};
