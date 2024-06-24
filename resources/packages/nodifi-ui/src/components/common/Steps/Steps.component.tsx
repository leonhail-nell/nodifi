import { Box, List, ListItem, Typography, alpha } from '@mui/material';

export const Steps = ({ steps, index }: { steps: number; index: number }) => {
  return (
    <Box display={'flex'} justifyContent={'space-between'} alignItems={'center'} aria-label="Progress" flexGrow={1}>
      <Typography variant={'body2'}>
        Step {index + 1} of {steps}
      </Typography>
      <List role="list" sx={{ marginLeft: '8px', display: 'flex', justifyContent: 'center' }}>
        {Array(steps)
          .fill(0)
          .map((_step, stepIndex) => (
            <ListItem key={stepIndex} sx={{ padding: 1 }}>
              {stepIndex <= index ? (
                <Box
                  component={'span'}
                  display={'block'}
                  height={'10px'}
                  width={'10px'}
                  borderRadius={'8px'}
                  sx={(theme) => ({
                    backgroundColor: theme.palette.primary.main,
                    ...(stepIndex === index && {
                      outline: '3px solid',
                      outlineColor: alpha(theme.palette.primary.light, 0.3),
                    }),
                  })}
                />
              ) : (
                <Box
                  component={'span'}
                  display={'block'}
                  height={'10px'}
                  width={'10px'}
                  borderRadius={'8px'}
                  bgcolor={(theme) => theme.palette.grey[300]}
                />
              )}
            </ListItem>
          ))}
      </List>
    </Box>
  );
};
