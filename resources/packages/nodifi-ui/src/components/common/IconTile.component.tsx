import { Box, BoxProps, IconProps } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ResponsiveStyleValue } from '@mui/system';

interface IconTileProps extends BoxProps {
  icon: typeof SvgIcon;
  bgColour?: ResponsiveStyleValue<string>;
  iconColour?: ResponsiveStyleValue<string>;
  iconSize?: IconProps['fontSize'];
}

export const IconTile = ({
  icon,
  bgColour = 'primary.main',
  iconColour = 'white',
  iconSize = 'medium',
  ...rest
}: IconTileProps) => {
  const Icon = icon;

  return (
    <Box
      bgcolor={bgColour}
      padding={1.5}
      borderRadius={2}
      color={iconColour}
      display={'flex'}
      justifyContent={'center'}
      alignItems={'center'}
      {...rest}
    >
      <Icon fontSize={iconSize} />
    </Box>
  );
};
