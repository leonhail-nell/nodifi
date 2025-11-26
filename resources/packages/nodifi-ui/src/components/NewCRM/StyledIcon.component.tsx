import { Box } from '@mui/material';

export const StyledIcon = ({ icon }: { icon: JSX.Element }) => {
  return (
    <Box sx={(theme) => ({ backgroundColor: theme.palette.grey[50], padding: 1, borderRadius: 2, maxHeight: 40 })}>
      {icon}
    </Box>
  );
};
