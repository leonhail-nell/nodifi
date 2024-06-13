import { ChevronLeft } from '@mui/icons-material';
import { Button, ButtonProps, Stack, StackProps } from '@mui/material';
import { Link, To } from 'react-router-dom';

export interface NavigationBackProps extends StackProps {
  to?: To;
  label?: string;
  buttonProps?: ButtonProps;
}

export const NavigationBack = ({ to, label, buttonProps, ...rest }: NavigationBackProps) => {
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
