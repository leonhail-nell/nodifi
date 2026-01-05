import { Box, BoxProps } from '@mui/material';

interface CoPilotIconProps extends Omit<BoxProps, 'component'> {
  variant?: 'dark' | 'light';
  size?: number;
}

export const CoPilotIcon = ({
  variant = 'dark',
  size = 16,
  maxWidth = size,
  maxHeight = size,
  ...props
}: CoPilotIconProps) => {
  return (
    <Box
      component={'img'}
      maxWidth={maxWidth}
      maxHeight={maxHeight}
      src={
        variant === 'dark'
          ? `${import.meta.env.VITE_S3_URL}/img/copilot-icon.svg`
          : `/assets/img/copilot-icon-light.svg`
      }
      alt={'CoPilot Icon'}
      {...props}
    />
  );
};
