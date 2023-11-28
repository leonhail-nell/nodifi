import { NavigationCardMenuItem, NavigationCardMenuProps } from '@/components';
import { MoreVert } from '@mui/icons-material';
import { Box, IconButton, ListItemIcon, ListItemText, Menu, MenuItem, MenuList } from '@mui/material';
import { MouseEvent, useState } from 'react';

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
    e.stopPropagation();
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
