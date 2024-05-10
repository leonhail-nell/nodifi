import { ChevronLeft } from '@mui/icons-material';
import { Button, ButtonProps, Stack, StackProps } from '@mui/material';

export interface NavigationBackProps extends StackProps {
  label?: string;
  buttonProps?: ButtonProps;
}

export const NavigationBack = ({ label, buttonProps, ...rest }: NavigationBackProps) => {
  return (
    <Stack direction={'row'} {...rest}>
      <Button data-testid={'NavigationBackButton'} variant="light" startIcon={<ChevronLeft />} {...buttonProps}>
        {label || 'Back'}
      </Button>
    </Stack>
  );
};
