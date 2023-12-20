import { Box, Button, Dialog, Stack } from '@mui/material';
import { BaseDialogProps } from './BaseDialog.types';
import { BaseDialogHeader } from './BaseDialogHeader.component';

export const BaseDialog = ({ title, actions, onClose, actionsSx, children, ...rest }: BaseDialogProps) => {
  return (
    <Dialog PaperProps={{ sx: { overflow: 'hidden', width: 500 } }} {...rest}>
      <Stack height={'100%'} direction={'column'}>
        <BaseDialogHeader title={title} onClose={onClose} />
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
              >
                {action.text}
              </Button>
            ))}
          </Stack>
        )}
      </Stack>
    </Dialog>
  );
};
