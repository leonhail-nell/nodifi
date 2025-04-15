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
  SvgIcon,
} from '@mui/material';
import { MouseEvent, useState } from 'react';

interface NavigationCardMenuProps extends BoxProps {
  menuItems?: NavigationCardMenuItem[];
}

interface NavigationCardMenuItem {
  icon: typeof SvgIcon;
  text: string;
  onClick: () => void;
}

export const NavigationCardMenu = ({ menuItems, ...rest }: NavigationCardMenuProps) => {
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const handleClick = (event: MouseEvent<HTMLElement>) => {
    event.stopPropagation();
    setAnchorEl(event.currentTarget);
  };
  const handleClose = (e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  };
  const handleClickItem = (item: NavigationCardMenuItem, e: MouseEvent<HTMLElement>) => {
    item.onClick();
    handleClose(e);
  };

  return (
    <Box {...(rest as typeof Box)}>
      <Box display="flex">
        <IconButton id="navigation-card-menu-button" onClick={handleClick} size="small">
          <MoreVert fontSize="large" />
        </IconButton>
      </Box>
      <Menu
        id="navigation-card-menu"
        anchorEl={anchorEl}
        open={Boolean(anchorEl)}
        onClose={handleClose}
        slotProps={{
          paper: {
            sx: {
              minWidth: 210,
            },
          },
        }}
      >
        <MenuList>
          {menuItems?.map((item) => (
            <MenuItem key={item.text} onClick={(e) => handleClickItem(item, e)}>
              <ListItemIcon>
                <item.icon />
              </ListItemIcon>
              <ListItemText>{item.text}</ListItemText>
            </MenuItem>
          ))}
        </MenuList>
      </Menu>
    </Box>
  );
};
