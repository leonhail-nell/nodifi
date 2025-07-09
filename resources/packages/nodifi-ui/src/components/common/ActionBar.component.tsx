import AddIcon from '@mui/icons-material/Add';
import MenuIcon from '@mui/icons-material/Menu';
import { Avatar, Button, IconButton, Menu, MenuItem, Stack, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useCurrentUser } from '../../hooks';
import { NavigationItem } from '../../types/navigation';

interface ActionBarProps {
  items: NavigationItem[];
  navigationControl?: () => void;
}

export const ActionBar = ({ items, navigationControl }: ActionBarProps) => {
  const { data: currentUser } = useCurrentUser();
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);
  const open = Boolean(anchorEl);
  const navigate = useNavigate();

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

  return (
    <Stack
      direction={'row'}
      sx={(theme) => ({
        border: 1,
        borderRight: 0,
        borderLeft: 0,
        borderColor: theme.palette.grey[300],
        p: 1,
        px: 2,
        alignItems: 'center',
      })}
    >
      {navigationControl && (
        <IconButton onClick={() => navigationControl()}>
          <MenuIcon fontSize={'medium'} color={'primary'} />
        </IconButton>
      )}

      <Stack direction={'row'} spacing={2} sx={{ flexGrow: 1, justifyContent: 'flex-end' }}>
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

        <Avatar
          variant={'rounded'}
          sx={{ bgcolor: 'grey.300', cursor: 'pointer' }}
          onClick={() => navigate('/account-settings')}
        >
          <Typography variant={'body1'} sx={{ color: 'text.primary' }}>
            {userInitials}
          </Typography>
        </Avatar>
      </Stack>
    </Stack>
  );
};
