import { CardButtonProps } from '@/components/buttons';
import { usePing } from '@/hooks';
import { ChevronLeft, ChevronRight } from '@mui/icons-material';
import { Box, Button, PaletteColorOptions, Stack, Typography, styled } from '@mui/material';
import { useEffect } from 'react';

const StyledButton = styled(Button)(({ theme }) => ({
  minWidth: 300,
  textTransform: 'none',
  borderRadius: '4px',
  padding: theme.spacing(2),
  fontWeight: 600,
  borderColor: theme.palette.grey[300],
}));

export const CardButton = ({ icon, direction = 'forward', ...rest }: CardButtonProps) => {
  const { getPing } = usePing();

  useEffect(() => {
    if (getPing.status !== 'success') return;

    console.log('data is: ', getPing);
  }, [getPing]);

  return (
    <StyledButton {...(rest as typeof Button)}>
      <Stack
        direction={direction === 'forward' ? 'row' : 'row-reverse'}
        spacing={1}
        justifyItems="start"
        alignItems="center"
        width={'100%'}
      >
        <Box
          sx={(theme) => ({
            bgcolor: theme.palette[(rest.color as keyof PaletteColorOptions) || 'primary']['main'],
            borderRadius: 1,
            p: 1,
          })}
          alignItems={'center'}
          justifyItems={'center'}
        >
          <Typography sx={(theme) => ({ color: theme.palette.background.paper, lineHeight: 0 })}>{icon}</Typography>
        </Box>
        <Box sx={(theme) => ({ flex: 1, flexGrow: 1, textAlign: 'left', color: theme.palette.primary.dark })}>
          {rest.children}
        </Box>
        {direction === 'forward' ? (
          <ChevronRight sx={(theme) => ({ color: theme.palette.primary.dark })} />
        ) : (
          <ChevronLeft sx={(theme) => ({ color: theme.palette.primary.dark })} />
        )}
      </Stack>
    </StyledButton>
  );
};
