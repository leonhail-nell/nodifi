import { Typography } from '@mui/material';

export const MoneyPlaceSettingsDescription = () => {
  return (
    <ul>
      <li>
        <Typography>
          Login into your <b>Moneyplace portal</b> with your current username and password
        </Typography>
      </li>
      <li>
        <Typography>Navigate to your user settings in the top right-hand corner</Typography>
      </li>
      <li>
        <Typography>Select Resources, under My Dashboard</Typography>
      </li>
      <li>
        <Typography>Navigate to your API access code</Typography>
      </li>
      <li>
        <Typography>Copy and paste the code into the credential loader</Typography>
      </li>
    </ul>
  );
};
