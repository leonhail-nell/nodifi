import CloseIcon from '@mui/icons-material/Close';
import { Alert, AlertColor, IconButton, Stack, Typography } from '@mui/material';
import { useAuth } from '@nodifi/auth';
import { useGetSystemNotifications, useLocalStorage } from '../../hooks';
import { usePlatformContext } from '../../providers/PlatformProvider';

export const SystemNotificationsBanner = () => {
  const { data: notifications = [] } = useGetSystemNotifications();
  const [dismissedIds, setDismissedIds] = useLocalStorage<number[]>('dismissed-system-notifications', []);
  const { platform, isNodifi } = usePlatformContext();
  const { user } = useAuth();

  const crm = user?.defaultGroup?.crm;

  const visibleNotifications = notifications.filter((notification) => {
    if (dismissedIds.includes(notification.id)) {
      return false;
    }

    if (notification.platforms && notification.platforms.length > 0 && !notification.platforms.includes(platform)) {
      return false;
    }

    if (notification.crms && notification.crms.length > 0 && crm && !notification.crms.includes(crm)) {
      return false;
    }

    return true;
  });

  const handleDismiss = (id: number) => {
    setDismissedIds([...dismissedIds, id]);
  };

  if (visibleNotifications.length === 0) {
    return null;
  }

  return (
    <Stack display="block">
      {visibleNotifications.map((notification) => (
        <Alert
          key={notification.id}
          severity={notification.severity as AlertColor}
          sx={[
            { fontWeight: 'light' },
            !isNodifi && {
              mt: 2,
              mx: 2,
              borderRadius: 2,
              mb: 1,
            },
          ]}
          action={
            <IconButton aria-label="close" color="inherit" size="small" onClick={() => handleDismiss(notification.id)}>
              <CloseIcon fontSize="inherit" />
            </IconButton>
          }
        >
          <Typography>
            <Typography component="span" variant="body2">
              {notification.title}:
            </Typography>{' '}
            {notification.description}
          </Typography>
        </Alert>
      ))}
    </Stack>
  );
};
