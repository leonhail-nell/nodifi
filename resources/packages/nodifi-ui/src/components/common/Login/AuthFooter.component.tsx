import { Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

interface AuthFooterProps {
  termsOfUseLink?: string;
  privacyPolicyLink?: string;
}

export const AuthFooter = ({ termsOfUseLink, privacyPolicyLink }: AuthFooterProps) => {
  return (
    <Stack direction={'row'} alignItems={'center'} spacing={3} position={'fixed'} bottom={16}>
      {termsOfUseLink && (
        <Link to={termsOfUseLink} style={{ textDecoration: 'none' }} target={'_blank'}>
          <Typography color={'textSecondary'}>Terms of Use</Typography>
        </Link>
      )}
      {privacyPolicyLink && (
        <Link to={privacyPolicyLink} style={{ textDecoration: 'none' }} target={'_blank'}>
          <Typography color={'textSecondary'}>Privacy Policy</Typography>
        </Link>
      )}
    </Stack>
  );
};
