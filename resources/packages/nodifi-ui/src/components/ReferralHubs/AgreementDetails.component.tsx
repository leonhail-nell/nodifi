import { Stack } from '@mui/material';
import { format } from 'date-fns';
import { KeyValue } from '../common/KeyValue.component';

interface AgreementDetailsProps {
  name?: string;
  email?: string;
  executedAt?: string;
}

export const AgreementDetails = ({ name, email, executedAt }: AgreementDetailsProps) => {
  if (!executedAt) return null;

  return (
    <Stack direction={'row'} justifyContent={'space-between'} sx={{ width: '50%' }}>
      <KeyValue keyText={'User'} valueText={`${name} (${email})`} direction={'column'} />
      <KeyValue keyText={'Date'} valueText={format(executedAt, "dd/MM/yyyy 'at' p")} direction="column" />
    </Stack>
  );
};
