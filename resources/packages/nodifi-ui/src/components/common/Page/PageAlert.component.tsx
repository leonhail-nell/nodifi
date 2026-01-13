import { Alert, Button, ButtonProps, Stack, Typography } from '@mui/material';
import { ComponentProps, isValidElement, ReactNode } from 'react';

type ActionProps = {
  text: string;
  onClick: () => void;
};

interface PageAlertProps extends ComponentProps<typeof Alert> {
  label: string | ReactNode;
  primaryAction?: ActionProps & { buttonProps?: ButtonProps };
}

export const PageAlert = ({ label, primaryAction, ...rest }: PageAlertProps) => {
  return (
    <Alert {...rest} sx={{ '& .MuiAlert-message': { flexGrow: 1 }, ...rest?.sx }}>
      <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'}>
        {isValidElement(label) ? (
          label
        ) : (
          <Typography variant={rest.variant === 'standard' ? 'body2' : 'small'} sx={{ color: 'inherit' }}>
            {label}
          </Typography>
        )}
        {primaryAction && (
          <Button
            variant={'text'}
            color="inherit"
            onClick={primaryAction.onClick}
            {...primaryAction.buttonProps}
            sx={{ py: 0, ...primaryAction.buttonProps?.sx }}
          >
            {primaryAction?.text}
          </Button>
        )}
      </Stack>
    </Alert>
  );
};
