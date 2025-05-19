import { paths } from '@/routes';
import { Box, Button, Stack, Typography } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { Link } from 'react-router-dom';

const Dashboard = () => {
  const { logout } = useAuth();
  return (
    <>
      <Typography>Authenticated dashboard page!</Typography>
      <Stack spacing={2}>
        <Box>
          <img src="https://media1.tenor.com/m/x8v1oNUOmg4AAAAd/rickroll-roll.gif" />
        </Box>

        <Box>
          <Button variant="contained" onClick={logout}>
            LOGOUT
          </Button>
        </Box>

        <Box>
          <Link to={paths.accountSettings.href()}>
            <Button variant="contained">Account Settings</Button>
          </Link>
        </Box>
      </Stack>
    </>
  );
};

export default Dashboard;
