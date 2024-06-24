import { Box, Stack, Typography } from '@mui/material';
import { grey } from '@mui/material/colors';

export const Key = () => {
  return (
    <Stack
      divider={<Box borderBottom={1} borderColor={grey[300]} />}
      sx={{
        flexShrink: 0,
        width: 40,
        borderLeft: 1,
        borderTop: 1,
        borderBottom: 1,
        borderColor: grey[300],
        borderTopLeftRadius: 4,
        borderBottomLeftRadius: 4,
      }}
    >
      {[1, 2, 3, 4, 5].map((i) => (
        <Box key={i} flex={1} display={'flex'} justifyContent={'center'} alignItems={'center'} bgcolor={grey[200]}>
          <Typography variant="body2">{i}</Typography>
        </Box>
      ))}
    </Stack>
  );
};
