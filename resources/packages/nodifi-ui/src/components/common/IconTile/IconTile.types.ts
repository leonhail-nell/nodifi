import { SvgIconComponent } from '@mui/icons-material';
import { BoxProps } from '@mui/material';
import { ResponsiveStyleValue } from '@mui/system';

export interface IconTileProps extends BoxProps {
  icon: SvgIconComponent;
  bgColour?: ResponsiveStyleValue<string>;
  iconColour?: ResponsiveStyleValue<string>;
}
