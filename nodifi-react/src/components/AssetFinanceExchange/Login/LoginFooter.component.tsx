import { Stack, Typography, styled } from '@mui/material';
import { Link } from 'react-router-dom';

const StyledTypography = styled(Typography)(({ theme }) => ({
  ':hover': {
    color: theme.palette.primary.main,
    cursor: 'pointer',
    textDecoration: 'underline',
  },
}));

export const LoginFooter = () => {
  return (
    <Stack direction={'row'} alignItems={'center'} spacing={3}>
      <Link to={'/terms-of-use'} style={{ textDecoration: 'none' }}>
        <StyledTypography color={'text.secondary'}>Terms of Use</StyledTypography>
      </Link>
      <Link to={'/privacy-policy'} style={{ textDecoration: 'none' }}>
        <StyledTypography color={'text.secondary'}>Privacy Policy</StyledTypography>
      </Link>
    </Stack>
  );
};
