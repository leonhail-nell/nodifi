import { Button, ButtonProps, Stack, StackProps } from '@mui/material';

export interface NavigationBackProps extends StackProps {
  buttonProps?: ButtonProps;
}

export const NavigationBack = ({ buttonProps, ...rest }: NavigationBackProps) => {
  return (
    <Stack direction={'row'} {...rest}>
      <Button variant="light" {...buttonProps}>
        Back
      </Button>
    </Stack>
  );
};
