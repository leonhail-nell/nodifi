import OpenInNew from '@mui/icons-material/OpenInNew';
import { Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export const SecurityFooter = () => {
  return (
    <Stack direction={'row'} alignItems={'center'} spacing={1}>
      <Typography color={'text.secondary'}>Your security is our priority.</Typography>

      <Link to={'/report-incident'}>
        <Stack display={'flex'} direction={'row'} alignItems={'center'} spacing={1}>
          <Typography sx={{ underline: 'always' }} color={'text.secondary'}>
            Report a concern
          </Typography>
          <OpenInNew fontSize={'inherit'} />
        </Stack>
      </Link>
    </Stack>
  );
};
