import { Link, List, ListItem, Typography } from '@mui/material';

export const MoneyPlaceSettingsDescription = () => {
  return (
    <Typography>
      <List
        sx={{
          listStyleType: 'disc',
          listStylePosition: 'inside',
        }}
        disablePadding
      >
        <ListItem disablePadding sx={{ display: 'list-item' }}>
          Login into your{' '}
          <Link target="_blank" href="https://moneyplace.com.au/broker/resources">
            Moneyplace portal
          </Link>{' '}
          with your current username and password
        </ListItem>
        <ListItem disablePadding sx={{ display: 'list-item' }}>
          Navigate to your user settings in the top right-hand corner
        </ListItem>
        <ListItem disablePadding sx={{ display: 'list-item' }}>
          Select Resources, under My Dashboard
        </ListItem>
        <ListItem disablePadding sx={{ display: 'list-item' }}>
          Navigate to your API access code
        </ListItem>
      </List>
    </Typography>
  );
};
