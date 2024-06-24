import { MoreVert, SvgIconComponent } from '@mui/icons-material';
import {
  Box,
  BoxProps,
  IconButton,
  ListItemIcon,
  ListItemText,
  Menu,
  MenuItem,
  MenuList,
  SvgIconProps,
} from '@mui/material';
import { MouseEvent, memo, useCallback, useState } from 'react';

export interface ActionsProps {
  title: string;
  icon?: SvgIconComponent;
  onClick: () => void;
}

export interface ActionsMenuProps extends BoxProps {
  actions?: ActionsProps[];
  size?: SvgIconProps['fontSize'] | number;
}

export const ActionsMenu = memo(({ actions, size = 'small', ...rest }: ActionsMenuProps) => {
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);

  const handleOpenMenu = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  }, []);

  const handleClickAction = useCallback(
    (action: ActionsProps, e: MouseEvent<HTMLElement>) => {
      action.onClick();
      handleClose(e);
    },
    [handleClose]
  );

  return (
    <Box {...rest}>
      <Box display="flex">
        <IconButton onClick={handleOpenMenu} size="small">
          <MoreVert
            fontSize={typeof size !== 'number' ? size : 'inherit'}
            width={typeof size === 'number' ? size : undefined}
            height={typeof size === 'number' ? size : undefined}
          />
        </IconButton>
      </Box>

      {actions && !!actions.length && (
        <Menu
          anchorEl={anchorEl}
          open={Boolean(anchorEl)}
          onClose={handleClose}
          slotProps={{
            paper: {
              sx: {
                minWidth: 260,
              },
            },
          }}
        >
          <MenuList>
            {actions.map((action) => (
              <MenuItem key={action.title} onClick={(e) => handleClickAction(action, e)}>
                {action.icon && (
                  <ListItemIcon>
                    <action.icon />
                  </ListItemIcon>
                )}
                <ListItemText>{action.title}</ListItemText>
              </MenuItem>
            ))}
          </MenuList>
        </Menu>
      )}
    </Box>
  );
});
