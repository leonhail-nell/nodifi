import { AlertColor } from '@mui/material';
import { ReactElement, ReactNode, createContext, useCallback, useMemo, useState } from 'react';

interface NotificationsProviderContext {
  notifications: NodifiNotification[];
  addNotification: (notification: NodifiNotification) => void;
}

interface NotificationsProviderProps {
  children: ReactNode;
}

type NodifiNotification = {
  title: string;
  description?: string;
  type?: AlertColor;
  code?: number;
};

export const NotificationsContext = createContext<NotificationsProviderContext | null>(null);

export const NotificationsProvider = ({ children }: NotificationsProviderProps): ReactElement => {
  const [notifications, setNotifications] = useState<NodifiNotification[]>([]);

  const addNotification = useCallback(
    (notification: NodifiNotification): NodifiNotification[] => {
      setNotifications([...notifications, notification]);
      return notifications;
    },
    [notifications]
  );

  const contextValue = useMemo(
    () => ({
      notifications,
      addNotification,
    }),
    [notifications, addNotification]
  );

  return <NotificationsContext.Provider value={contextValue}>{children}</NotificationsContext.Provider>;
};
