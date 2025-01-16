import ChevronLeft from '@mui/icons-material/ChevronLeft';
import { Button, ButtonProps, Stack, StackProps } from '@mui/material';
import { Link, To } from 'react-router-dom';

export interface NavigationBackProps extends StackProps {
  to?: To;
  label?: string;
  buttonProps?: ButtonProps;
  hide?: boolean;
}

export const NavigationBack = ({ to, label, buttonProps, hide = false, ...rest }: NavigationBackProps) => {
  if (hide) return;

  if (!to) {
    return (
      <Stack direction={'row'} {...rest}>
        <Button data-testid={'NavigationBackButton'} variant="light" startIcon={<ChevronLeft />} {...buttonProps}>
          {label || 'Back'}
        </Button>
      </Stack>
    );
  }

  return (
    <Stack direction={'row'} {...rest}>
      <Link to={to}>
        <Button data-testid={'NavigationBackButton'} variant="light" startIcon={<ChevronLeft />} {...buttonProps}>
          {label || 'Back'}
        </Button>
      </Link>
    </Stack>
  );
};
