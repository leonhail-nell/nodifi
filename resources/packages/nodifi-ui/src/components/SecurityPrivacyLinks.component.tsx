import OpenInNewIcon from '@mui/icons-material/OpenInNewOutlined';
import { Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export const SecurityPrivacyLinks = () => {
  return (
    <Stack direction={'row'} spacing={1} alignItems={'center'} my={2}>
      <Typography variant="small">Your security and privacy data is our priority.</Typography>
      <Link to={'/report-incident'}>
        <Typography variant="small" sx={{ textDecoration: 'underline' }} alignItems={'center'} display={'flex'}>
          <span>Report a concern</span>
          <OpenInNewIcon fontSize="inherit" />
        </Typography>
      </Link>
      <Link to={'/data-request'}>
        <Typography variant="small" sx={{ textDecoration: 'underline' }} alignItems={'center'} display={'flex'}>
          <span>Request your data</span>
          <OpenInNewIcon fontSize="inherit" />
        </Typography>
      </Link>
    </Stack>
  );
};
