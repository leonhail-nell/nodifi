import { BoxProps } from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { ResponsiveStyleValue } from '@mui/system';

export interface IconTileProps extends BoxProps {
  icon: typeof SvgIcon;
  bgColour?: ResponsiveStyleValue<string>;
  iconColour?: ResponsiveStyleValue<string>;
}
