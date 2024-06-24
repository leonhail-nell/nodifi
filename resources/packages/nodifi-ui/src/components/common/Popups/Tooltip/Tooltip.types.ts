import { TooltipProps } from '@mui/material';

export interface TooltipWrapperProps extends TooltipProps {
  handleTooltipClose: () => void;
}
