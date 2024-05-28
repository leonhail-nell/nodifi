import { AccountSettingsTabValue } from '@/constants';
import { Box, Stack } from '@mui/material';
import { Dispatch, SetStateAction, useEffect } from 'react';
import { useOutletContext } from 'react-router-dom';

export const UserSettingsIndex = () => {
  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();

  useEffect(() => {
    setCurrentTab(AccountSettingsTabValue.user);
  }, [setCurrentTab]);

  return (
    <Stack spacing={2}>
      <Box>User Settings Page</Box>
      <Box>Coming soon...</Box>
    </Stack>
  );
};
