import { NavigationCardMenuItem, NavigationCardMenuProps, NavigationCardProps } from '@/components/cards';
import { MoreVert } from '@mui/icons-material';
import {
  Box,
  Card,
  CardContent,
  CardProps,
  IconButton,
  ListItemIcon,
  ListItemText,
  Menu,
  MenuItem,
  MenuList,
  Stack,
  Typography,
  alpha,
  styled,
} from '@mui/material';
import { MouseEvent, useState } from 'react';
import { IconTile } from '../../index';

export const NavigationCardMenu = ({ menuItems }: NavigationCardMenuProps) => {
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const handleClick = (event: MouseEvent<HTMLElement>) => {
    setAnchorEl(event.currentTarget);
  };
  const handleClose = () => {
    setAnchorEl(null);
  };
  const handleClickItem = (item: NavigationCardMenuItem) => {
    item.onClick();
    handleClose();
  };

  return (
    <>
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
            <MenuItem key={item.text} onClick={() => handleClickItem(item)}>
              <ListItemIcon>
                <item.icon />
              </ListItemIcon>
              <ListItemText>{item.text}</ListItemText>
            </MenuItem>
          ))}
        </MenuList>
      </Menu>
    </>
  );
};

const StyledCard = styled(Card)<CardProps>(({ theme }) => ({
  maxWidth: 400,
  transitionProperty: 'all',
  transitionDuration: `${theme.transitions.duration.short}ms`,
  transitionTimingFunction: theme.transitions.easing.easeInOut,
  cursor: 'pointer',
  '&:hover': {
    borderColor: theme.palette.primary.main,
    backgroundColor: alpha(theme.palette.primary.main, 0.04),
  },
  '& .MuiCardContent-root': {
    '&:last-child': {
      paddingBottom: '16px',
    },
  },
}));

export const NavigationCard = ({
  title = 'Card Title',
  description = 'Card description',
  variant = 'outlined',
  icon,
  NavigationCardMenuProps,
  ...rest
}: NavigationCardProps) => {
  return (
    <StyledCard variant={variant} {...rest}>
      <CardContent>
        <Stack display="flex" direction={icon ? 'row' : 'row-reverse'} justifyContent="space-between">
          {icon && <IconTile icon={icon} />}
          {NavigationCardMenuProps?.menuItems && (
            <Box display="flex" alignSelf="start" justifyContent="start">
              <NavigationCardMenu menuItems={NavigationCardMenuProps.menuItems} />
            </Box>
          )}
        </Stack>
        <Box marginTop={2}>
          <Typography variant="h6" noWrap>
            {title}
          </Typography>
          <Typography noWrap>{description}</Typography>
        </Box>
      </CardContent>
    </StyledCard>
  );
};
