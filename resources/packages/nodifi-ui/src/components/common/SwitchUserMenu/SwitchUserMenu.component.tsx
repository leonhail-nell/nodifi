import AccountCircleIcon from '@mui/icons-material/AccountCircle';
import SearchIcon from '@mui/icons-material/Search';
import { Box, Button, InputAdornment, MenuItem, MenuList, Paper, Popover, TextField, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { useNavigate } from 'react-router';
import { useCurrentUser } from '../../../hooks/useCurrentUser';
import { useDebounce } from '../../../hooks/useDebounce';
import { useImpersonatableUsers } from '../../../hooks/useImpersonatableUsers';
import { useImpersonation } from '../../../hooks/useImpersonation';

interface SwitchUserMenuProps {
  anchorEl: HTMLElement | null;
  open: boolean;
  onClose: () => void;
}

export const SwitchUserMenu = ({ anchorEl, open, onClose }: SwitchUserMenuProps) => {
  const navigate = useNavigate();
  const [search, setSearch] = useState('');
  const debouncedSearch = useDebounce(search, 300);
  const { data: currentUser } = useCurrentUser();
  const { startImpersonation, stopImpersonation, isImpersonating, isStopping } = useImpersonation();

  const hasSearch = debouncedSearch.length > 0;
  const { data: groups, isLoading } = useImpersonatableUsers({
    filter: debouncedSearch,
    enabled: open && hasSearch,
  });

  const handleMyAccount = useCallback(() => {
    onClose();
    navigate('/account-settings');
  }, [onClose, navigate]);

  const handleSelectUser = useCallback(
    (userId: string) => {
      startImpersonation(userId);
      onClose();
    },
    [startImpersonation, onClose]
  );

  return (
    <Popover
      open={open}
      anchorEl={anchorEl}
      onClose={onClose}
      anchorOrigin={{ vertical: 'bottom', horizontal: 'right' }}
      transformOrigin={{ vertical: 'top', horizontal: 'right' }}
      slotProps={{
        paper: {
          sx: { width: 329, maxHeight: 571, display: 'flex', flexDirection: 'column' },
        },
      }}
    >
      <Paper elevation={0} sx={{ p: 2, display: 'flex', flexDirection: 'column', overflow: 'hidden', height: '100%' }}>
        <MenuItem onClick={handleMyAccount} sx={{ mx: -1, borderRadius: 1 }}>
          <AccountCircleIcon sx={{ mr: 1.5, color: 'text.secondary' }} />
          <Typography variant="body2">My Account</Typography>
        </MenuItem>

        <Typography variant="subtitle1" fontWeight={600} sx={{ mt: 1 }}>
          User Impersonation
        </Typography>

        {isImpersonating && (
          <>
            <Typography variant="caption" sx={{ mt: 1 }}>
              Currently impersonating:
            </Typography>

            <Box sx={{ bgcolor: 'grey.100', borderRadius: 1, px: 2, py: 1, mt: 1 }}>
              <Typography variant="body2" fontWeight={600}>
                {currentUser?.user?.name}
              </Typography>
              <Typography variant="caption" color="text.secondary">
                {currentUser?.user?.email}
              </Typography>
            </Box>

            <Button
              variant="light"
              color="warning"
              onClick={() => {
                stopImpersonation();
                onClose();
              }}
              disabled={isStopping}
              fullWidth
              sx={{ mt: 1 }}
            >
              End Impersonation
            </Button>
          </>
        )}

        {!isImpersonating && (
          <>
            <TextField
              size="small"
              placeholder="Search"
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              slotProps={{
                input: {
                  startAdornment: (
                    <InputAdornment position="start">
                      <SearchIcon fontSize="small" />
                    </InputAdornment>
                  ),
                },
              }}
              sx={{ mt: 1 }}
              fullWidth
            />

            <Box sx={{ overflowY: 'auto', overflowX: 'hidden', flex: 1 }}>
              {!hasSearch && (
                <Typography variant="body2" color="text.secondary" sx={{ p: 2 }}>
                  Search for a user to impersonate.
                </Typography>
              )}

              {hasSearch && isLoading && (
                <Typography variant="body2" color="text.secondary" sx={{ p: 2 }}>
                  Loading users...
                </Typography>
              )}

              {hasSearch && !isLoading && groups && groups.length === 0 && (
                <MenuList>
                  <MenuItem disabled>
                    <Typography variant="body2" color="text.primary">
                      No users found.
                    </Typography>
                  </MenuItem>
                </MenuList>
              )}

              {hasSearch && groups && groups.length > 0 && (
                <MenuList>
                  {groups.map((group) => [
                    <MenuItem
                      key={`group-${group.groupId}`}
                      disabled
                      sx={{ '&.Mui-disabled': { opacity: 1 }, bgcolor: 'grey.100', mx: -2, px: 4 }}
                    >
                      <Typography variant="body2" fontWeight={600}>
                        {group.groupName}
                      </Typography>
                    </MenuItem>,
                    ...group.users.map((user) => (
                      <MenuItem key={user.id} onClick={() => handleSelectUser(user.id)}>
                        <Box>
                          <Typography variant="body2">{user.name}</Typography>
                          <Typography variant="caption" color="text.secondary">
                            {user.email}
                          </Typography>
                        </Box>
                      </MenuItem>
                    )),
                  ])}
                </MenuList>
              )}
            </Box>
          </>
        )}
      </Paper>
    </Popover>
  );
};
