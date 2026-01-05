import { Stack, Typography } from '@mui/material';

export const UserDetails = () => {
  return (
    <Stack
      mt={{
        xs: 2,
        md: 0,
      }}
      spacing={1}
      direction={'row'}
      alignItems={'center'}
      flexWrap={'wrap'}
    >
      <Typography variant="h6" sx={{ color: (theme) => theme.palette.text.secondary }}></Typography>
      <Typography variant="h6" fontWeight={400} sx={{ color: (theme) => theme.palette.text.secondary }}></Typography>
    </Stack>
  );
};
