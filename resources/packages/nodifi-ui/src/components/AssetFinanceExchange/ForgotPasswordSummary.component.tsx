import { Button, Stack, Typography } from '@mui/material';
import { Link, useNavigate } from 'react-router-dom';

export const ForgotPasswordSummary = ({ email }: { email: string }) => {
  const navigate = useNavigate();

  return (
    <Stack spacing={2}>
      <Typography>
        If an account exists for {email} a password reset email will be sent with instructions to reset your password.
      </Typography>
      <Typography color={'text.secondary'}>Password reset links are valid for one hour.</Typography>
      <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
        <Link to={'/login'}>
          <Button variant={'contained'} color={'primary'} onClick={() => navigate('/login')}>
            Back To Login
          </Button>
        </Link>
      </Stack>
    </Stack>
  );
};
