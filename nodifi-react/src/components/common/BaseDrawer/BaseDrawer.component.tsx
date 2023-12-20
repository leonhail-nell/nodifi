import { Box, Button, Drawer, Stack } from '@mui/material';
import { BaseDrawerProps } from './BaseDrawer.types';
import { BaseDrawerHeader } from './BaseDrawerHeader.component';

export const BaseDrawer = ({ title, actions, onClose, actionsSx, children, ...rest }: BaseDrawerProps) => {
  return (
    <Drawer
      PaperProps={{ sx: { overflow: 'hidden', width: { xs: '100%', sm: '95%', md: '80%', lg: '50%', xl: '50%' } } }}
      {...rest}
    >
      <Stack height={'100%'} direction={'column'}>
        <BaseDrawerHeader title={title} onClose={onClose} />
        <Box flex={1} overflow={'auto'} paddingX={3}>
          {children}
        </Box>
        {actions && (
          <Stack padding={3} gap={2} sx={{ flexDirection: 'row', justifyContent: 'flex-end', ...actionsSx }}>
            {actions.map((action, idx) => (
              <Button
                key={idx}
                variant={'contained'}
                sx={{ ...action.sx }}
                {...(action.icon && { startIcon: <action.icon /> })}
                onClick={action.onClick}
                {...action.buttonProps}
              >
                {action.text}
              </Button>
            ))}
          </Stack>
        )}
      </Stack>
    </Drawer>
  );
};
