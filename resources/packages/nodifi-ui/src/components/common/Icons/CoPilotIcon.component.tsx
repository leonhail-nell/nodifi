import { Box, BoxProps } from '@mui/material';

interface CoPilotIconProps extends Omit<BoxProps, 'component'> {
  size?: number;
}

export const CoPilotIcon = ({ size = 16, maxWidth = size, maxHeight = size, ...props }: CoPilotIconProps) => {
  return (
    <Box
      component={'img'}
      maxWidth={maxWidth}
      maxHeight={maxHeight}
      src={`${import.meta.env.VITE_S3_URL}/img/copilot-icon.svg`}
      alt={'CoPilot Icon'}
      {...props}
    />
  );
};
