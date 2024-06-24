import { TooltipWrapperProps } from '@/components/common';
import { ClickAwayListener, Tooltip } from '@mui/material';
import { ReactElement } from 'react';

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
