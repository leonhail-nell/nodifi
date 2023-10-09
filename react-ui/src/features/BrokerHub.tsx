import { Button, Typography, useTheme } from '@mui/material';
import { ReactElement } from 'react';
import { BrowserRouter, Link, Route, Routes } from 'react-router-dom';
import { usePing } from '../hooks';

export const BrokerHub = (): ReactElement => {
  const theme = useTheme();

  const { getPing } = usePing();

  console.log('data is: ', getPing);

  const RouteOne = () => <h1>Route One</h1>;
  const RouteTwo = () => <h1>Route Two</h1>;
  const RouteThree = () => <h1>Route Three</h1>;
  const BrokerHubIndex = () => (
    <>
      <h1>Broker Hub</h1>
      <Button variant="contained" sx={{ bgcolor: theme.palette.primary.main }}>
        <Link to="/broker-hub/route-one">
          <Typography sx={{ color: 'palette.primary.error.main' }}>Route One</Typography>
        </Link>
      </Button>
      <Button variant="outlined">
        <Link to="/broker-hub/route-two">Route Two</Link>
      </Button>
      <Button variant="outlined">
        <Link to="/broker-hub/route-three">Route Three</Link>
      </Button>
    </>
  );

  return (
    <>
      <BrowserRouter>
        <Routes>
          <Route path="/broker-hub" element={<BrokerHubIndex />} />
          <Route path="/broker-hub/route-one" element={<RouteOne />} />
          <Route path="/broker-hub/route-two" element={<RouteTwo />} />
          <Route path="/broker-hub/route-three" element={<RouteThree />} />
        </Routes>
      </BrowserRouter>
    </>
  );
};
