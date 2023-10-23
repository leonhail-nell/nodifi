import { SvgIconComponent } from '@mui/icons-material';
import { ResponsiveStyleValue } from '@mui/system';

export type IconTileProps = {
  icon: SvgIconComponent;
  bgColour?: ResponsiveStyleValue<string>;
  iconColour?: ResponsiveStyleValue<string>;
};
