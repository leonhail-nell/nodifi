import { Box } from '@mui/material';
import { IconTileProps } from './IconTile.types';

export const IconTile = ({ icon, bgColour = 'primary.main', iconColour = 'white', ...rest }: IconTileProps) => {
  const Icon = icon;

  return (
    <Box
      bgcolor={bgColour}
      padding={1.5}
      borderRadius={2}
      color={iconColour}
      display={'flex'}
      justifyContent={'center'}
      {...rest}
    >
      <Icon />
    </Box>
  );
};
