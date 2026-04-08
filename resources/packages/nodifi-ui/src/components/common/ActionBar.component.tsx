import AddIcon from '@mui/icons-material/Add';
import MenuIcon from '@mui/icons-material/Menu';
import WarningAmberIcon from '@mui/icons-material/WarningAmber';
import {
  Avatar,
  Badge,
  Button,
  Chip,
  IconButton,
  Menu,
  MenuItem,
  Stack,
  Typography,
  useMediaQuery,
} from '@mui/material';
import { NavigationItem } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router';
import { useCurrentUser, useImpersonation } from '../../hooks';
import { useLayoutProvider } from '../../providers';
import { SwitchUserMenu } from './SwitchUserMenu/SwitchUserMenu.component';

interface ActionBarProps {
  items: NavigationItem[];
  notificationCount?: number;
  onNotificationClick?: () => void;
}

export const ActionBar = ({ items, notificationCount, onNotificationClick }: ActionBarProps) => {
  const { data: currentUser } = useCurrentUser();
  const { isImpersonating } = useImpersonation();
  const {
    navigationControl: { isNavigationOpen, handleOpenNavigation },
  } = useLayoutProvider();
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const [userMenuAnchorEl, setUserMenuAnchorEl] = useState<null | HTMLElement>(null);
  const isMobile = useMediaQuery((theme) => theme.breakpoints.down('sm'));
  const open = Boolean(anchorEl);
  const userMenuOpen = Boolean(userMenuAnchorEl);
  const navigate = useNavigate();

  const canImpersonate = currentUser?.user?.userSettings?.canImpersonateUsers ?? false;

  const userInitials = useMemo(() => {
    if (!currentUser?.user.firstName && !currentUser?.user.lastName) return '?';

    const firstInitial = currentUser?.user.firstName?.charAt(0)?.toUpperCase() || '';
    const lastInitial = currentUser?.user.lastName?.charAt(0)?.toUpperCase() || '';

    return `${firstInitial}${lastInitial}`;
  }, [currentUser?.user]);

  const handleClose = useCallback(() => {
    setAnchorEl(null);
  }, []);

  const handleClickMenuItem = useCallback(
    (route: string) => {
      navigate(route);
      handleClose();
    },
    [handleClose, navigate]
  );

  const handleOpenMenu = useCallback((event: React.MouseEvent<HTMLButtonElement>) => {
    setAnchorEl(event.currentTarget);
  }, []);

  const handleAvatarClick = useCallback(
    (event: React.MouseEvent<HTMLElement>) => {
      if (canImpersonate || isImpersonating) {
        setUserMenuAnchorEl(event.currentTarget);
      } else {
        navigate('/account-settings');
      }
    },
    [canImpersonate, isImpersonating, navigate]
  );

  const handleCloseUserMenu = useCallback(() => {
    setUserMenuAnchorEl(null);
  }, []);

  return (
    <Stack
      direction={'row'}
      sx={(theme) => ({
        border: 1,
        borderRight: 0,
        borderLeft: 0,
        borderTop: 0,
        borderColor: theme.palette.grey[300],
        p: 1,
        px: 2,
        alignItems: 'center',
      })}
    >
      <IconButton onClick={() => handleOpenNavigation(!isNavigationOpen)}>
        <MenuIcon fontSize={'medium'} color={'primary'} />
      </IconButton>

      <Stack direction={'row'} spacing={2} sx={{ flexGrow: 1, justifyContent: 'flex-end', alignItems: 'center' }}>
        {isImpersonating && <Chip label="Impersonation Active" variant="light" color="warning" size="medium" />}

        {!isMobile && (
          <>
            {notificationCount !== undefined && notificationCount > 0 && (
              <IconButton color="warning" onClick={onNotificationClick}>
                <Badge badgeContent={notificationCount} color="warning">
                  <WarningAmberIcon />
                </Badge>
              </IconButton>
            )}
            <Button variant={'contained'} onClick={handleOpenMenu}>
              <AddIcon fontSize={'medium'} sx={{ color: '#ffffff', mr: 1 }} />
              <Typography color="#ffffff">New</Typography>
            </Button>
            <Menu id={'action-bar-menu'} anchorEl={anchorEl} open={open} onClose={handleClose}>
              {items.map((item) => (
                <MenuItem key={item.label} onClick={() => handleClickMenuItem(item.route)}>
                  <Stack direction={'row'} spacing={1} alignItems={'center'}>
                    <item.icon fontSize={'small'} />
                    <Typography variant={'body1'}>{item.label}</Typography>
                  </Stack>
                </MenuItem>
              ))}
            </Menu>
          </>
        )}

        <Avatar variant={'rounded'} sx={{ bgcolor: 'grey.300', cursor: 'pointer' }} onClick={handleAvatarClick}>
          <Typography variant={'body1'} sx={{ color: 'text.primary' }}>
            {userInitials}
          </Typography>
        </Avatar>

        {(canImpersonate || isImpersonating) && (
          <SwitchUserMenu anchorEl={userMenuAnchorEl} open={userMenuOpen} onClose={handleCloseUserMenu} />
        )}
      </Stack>
    </Stack>
  );
};
