import ArrowDropDownIcon from '@mui/icons-material/ArrowDropDown';
import { LoadingButton } from '@mui/lab';
import {
  Button,
  ButtonGroup,
  ClickAwayListener,
  Grow,
  ListItemIcon,
  ListItemText,
  MenuItem,
  MenuList,
  Paper,
  Popper,
  alpha,
} from '@mui/material';
import { useCallback, useRef, useState } from 'react';
import { SplitButtonProps } from './SplitButton.types';

export const SplitButton = ({ buttonText, buttonProps, actions, ...rest }: SplitButtonProps) => {
  const [open, setOpen] = useState(false);
  const anchorRef = useRef<HTMLDivElement>(null);

  const handleToggle = useCallback(() => {
    setOpen((prevOpen) => !prevOpen);
  }, []);

  const handleClose = useCallback((event: Event) => {
    if (anchorRef.current && anchorRef.current.contains(event.target as HTMLElement)) {
      return;
    }

    setOpen(false);
  }, []);

  return (
    <>
      <ButtonGroup variant="light" ref={anchorRef} {...rest}>
        <LoadingButton
          {...buttonProps}
          sx={(theme) => ({ borderRight: 1, borderRightColor: alpha(theme.palette.primary.main, 0.3) })}
        >
          {buttonText}
        </LoadingButton>
        <Button onClick={handleToggle} sx={{ width: 40 }}>
          <ArrowDropDownIcon />
        </Button>
      </ButtonGroup>
      <Popper
        sx={{
          zIndex: 1,
        }}
        open={open}
        anchorEl={anchorRef.current}
        role={undefined}
        placement={'bottom-end'}
        transition
        disablePortal
        modifiers={[
          {
            name: 'offset',
            options: {
              offset: [0, 6],
            },
          },
        ]}
      >
        {({ TransitionProps }) => (
          <Grow
            {...TransitionProps}
            style={{
              transformOrigin: 'center bottom',
            }}
          >
            <Paper sx={{ minWidth: 180 }} elevation={8}>
              <ClickAwayListener onClickAway={handleClose}>
                <MenuList autoFocusItem>
                  {actions?.map((action, idx) => (
                    <MenuItem
                      key={idx}
                      onClick={() => {
                        action.onClick?.();
                        setOpen(false);
                      }}
                      disabled={action.disabled}
                    >
                      {action.icon && (
                        <ListItemIcon>
                          <action.icon />
                        </ListItemIcon>
                      )}
                      <ListItemText>{action.title}</ListItemText>
                    </MenuItem>
                  ))}
                </MenuList>
              </ClickAwayListener>
            </Paper>
          </Grow>
        )}
      </Popper>
    </>
  );
};
