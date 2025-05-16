import { Button, Typography } from '@mui/material';
import { useAuth } from '@nodifi/auth';

const Dashboard = () => {
  const { logout } = useAuth();
  return (
    <>
      <Typography>Authenticated dashboard page!</Typography>
      <img src="https://media1.tenor.com/m/x8v1oNUOmg4AAAAd/rickroll-roll.gif" />
      <br />
      <Button variant="contained" onClick={logout}>
        LOGOUT
      </Button>
    </>
  );
};

export default Dashboard;
