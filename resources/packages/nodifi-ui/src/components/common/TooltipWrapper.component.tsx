import { ClickAwayListener, Tooltip, TooltipProps } from '@mui/material';
import { ReactElement } from 'react';

interface TooltipWrapperProps extends TooltipProps {
  handleTooltipClose: () => void;
}

export const TooltipWrapper = ({ handleTooltipClose, ...rest }: TooltipWrapperProps): ReactElement => {
  return (
    <ClickAwayListener onClickAway={handleTooltipClose}>
      <Tooltip
        PopperProps={{
          disablePortal: true,
        }}
        disableFocusListener
        disableHoverListener
        disableTouchListener
        {...rest}
      >
        {rest.children}
      </Tooltip>
    </ClickAwayListener>
  );
};
