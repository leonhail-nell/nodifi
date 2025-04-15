import { Box, Stack } from '@mui/material';
import { grey } from '@mui/material/colors';
import { ITEM_HEIGHT } from './PrioritySelector.component';

export const BackgroundContainer = ({ itemCount }: { itemCount: number }) => {
  return (
    <Stack
      sx={{
        position: 'absolute',
        width: '100%',
        height: '100%',
        top: 0,
        left: 0,
        zIndex: -1,
        bgcolor: grey[100],
      }}
      divider={<Box borderBottom={1} borderColor={grey[300]} />}
    >
      {Array.from({ length: itemCount }, (_, index) => index + 1).map((x) => (
        <Box key={x} height={ITEM_HEIGHT} />
      ))}
    </Stack>
  );
};
