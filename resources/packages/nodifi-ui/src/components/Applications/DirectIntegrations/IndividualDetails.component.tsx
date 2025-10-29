import PermIdentityOutlinedIcon from '@mui/icons-material/PermIdentityOutlined';
import { Avatar, Stack, Typography } from '@mui/material';
import { formatPhoneWithPattern } from '@nodifi/utils';

interface IndividualDetailsProps {
  name: string;
  email: string;
  mobileNumber: string;
  role: string | null;
}

export const IndividualDetails = ({ name, role, email, mobileNumber }: IndividualDetailsProps) => {
  return (
    <Stack direction="row" alignItems="start" spacing={1}>
      <Avatar variant="rounded" sx={{ backgroundColor: 'green.50' }}>
        <PermIdentityOutlinedIcon color="success" />
      </Avatar>
      <Stack>
        <Stack direction={'row'} spacing={2} alignItems={'center'}>
          <Typography variant="body2">{name}</Typography>
          <Typography variant="small">{role}</Typography>
        </Stack>
        <Typography variant="small">
          {formatPhoneWithPattern(mobileNumber)}
          {mobileNumber && email && <> • </>}
          {email}
        </Typography>
      </Stack>
    </Stack>
  );
};
