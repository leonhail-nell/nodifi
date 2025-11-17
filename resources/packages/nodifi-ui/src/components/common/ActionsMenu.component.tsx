import MoreVert from '@mui/icons-material/MoreVert';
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
  Typography,
} from '@mui/material';
import SvgIcon from '@mui/material/SvgIcon';
import { MouseEvent, memo, useCallback, useState } from 'react';
import { TypeOfMuiColours } from '../../constants';

export interface ActionsProps {
  title: string;
  color?: TypeOfMuiColours;
  icon?: typeof SvgIcon;
  onClick: () => void;
}

interface ActionsMenuProps extends BoxProps {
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
      <Box display="flex" justifyContent={'center'}>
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
            {actions.map((action, index) => (
              <MenuItem key={`action-menu-item-${index}`} onClick={(e) => handleClickAction(action, e)}>
                {action.icon && (
                  <ListItemIcon>
                    <action.icon color={action.color} />
                  </ListItemIcon>
                )}
                <ListItemText>
                  <Typography color={action.color}>{action.title}</Typography>
                </ListItemText>
              </MenuItem>
            ))}
          </MenuList>
        </Menu>
      )}
    </Box>
  );
});
