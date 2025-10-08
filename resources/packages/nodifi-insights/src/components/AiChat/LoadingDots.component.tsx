import { Stack, useTheme } from '@mui/material';
import { Motion } from '@nodifi/ui';

export const LoadingDots = () => {
  const theme = useTheme();

  return (
    <Stack
      direction={'row'}
      sx={{
        paddingX: 1.75,
        paddingY: 1.25,
        maxWidth: 80,
      }}
      spacing={0.5}
      alignItems={'center'}
      justifyContent={'center'}
    >
      {Array.from({ length: 3 }).map((_, index) => (
        <Motion key={index} type={'pulse'} custom={{ index }} animate>
          <svg width={12} viewBox={'0 0 16 16'}>
            <circle fill={theme.palette.primary.main} r={'6'} cx={'8'} cy={'8'} />
          </svg>
        </Motion>
      ))}
    </Stack>
  );
};
