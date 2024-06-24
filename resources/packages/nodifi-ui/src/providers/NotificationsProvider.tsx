import { Alert, AlertColor, AlertTitle, Snackbar } from '@mui/material';
import { ReactElement, ReactNode, createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';

interface NotificationsProviderContext {
  notifications: NodifiNotification[];
  addNotification: (notification: NodifiNotification) => void;
}

interface NotificationsProviderProps {
  children: ReactNode;
}

type NodifiNotification = {
  title?: string;
  description?: string;
  severity?: AlertColor;
  code?: number;
};

export const NotificationsContext = createContext<NotificationsProviderContext | null>(null);

export const NotificationsProvider = ({ children }: NotificationsProviderProps): ReactElement => {
  const [notifications, setNotifications] = useState<NodifiNotification[]>([]);
  const [currentNotification, setCurrentNotification] = useState<NodifiNotification>();
  const [open, setOpen] = useState(false);

  const addNotification = useCallback(
    (notification: NodifiNotification) => {
      setNotifications([...notifications, notification]);

      return notifications;
    },
    [notifications]
  );

  const displayNextNotification = useCallback(() => {
    if (notifications.length > 0) {
      setCurrentNotification(notifications.shift());
      setOpen(true);
    }
  }, [notifications]);

  const handleClose = useCallback(() => {
    setOpen(false);
    displayNextNotification();
  }, [displayNextNotification]);

  useEffect(() => {
    if (notifications.length > 0) {
      displayNextNotification();
    }
  }, [notifications, displayNextNotification]);

  const contextValue = useMemo(
    () => ({
      notifications,
      addNotification,
    }),
    [notifications, addNotification]
  );

  return (
    <NotificationsContext.Provider value={contextValue}>
      <Snackbar
        open={open}
        autoHideDuration={3000}
        onClose={handleClose}
        anchorOrigin={{ vertical: 'top', horizontal: 'right' }}
      >
        <Alert onClose={handleClose} severity={currentNotification?.severity} sx={{ width: '100%' }}>
          {currentNotification?.title && <AlertTitle>{currentNotification?.title}</AlertTitle>}
          {currentNotification?.description}
        </Alert>
      </Snackbar>
      {children}
    </NotificationsContext.Provider>
  );
};

export const useNotifications = (): NotificationsProviderContext => {
  const context = useContext(NotificationsContext);

  if (!context) {
    throw new Error('useNotifications must be used within a NotificationsProvider');
  }

  return context;
};
