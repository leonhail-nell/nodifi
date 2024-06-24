import {
  CloseModalFn,
  LayoutProviderContext,
  LayoutProviderProps,
  Modals,
  OpenModalFn,
  RegisterModalFn,
} from '@/types';
import { ReactElement, createContext, useCallback, useMemo, useState } from 'react';

export const LayoutContext = createContext<LayoutProviderContext | null>(null);

export const LayoutProvider = ({ children }: LayoutProviderProps): ReactElement => {
  const [modals, setModals] = useState<Modals>();

  const handleClose = useCallback<CloseModalFn>(
    (id) => {
      setModals((prev) => {
        const modal = prev?.[id];

        if (!modal) {
          return prev;
        }

        modal.open = false;

        return { ...prev, [id]: { ...modal, open: false } };
      });
    },
    [setModals]
  );

  const registerModal = useCallback<RegisterModalFn>(
    (id) => {
      setModals((prev) => {
        if (!prev) {
          return { [id]: { id, open: false } } as Modals;
        }

        const modal = prev?.[id];

        return { ...prev, [id]: { ...modal, open: false } };
      });

      return { id };
    },
    [setModals]
  );

  const openModal = useCallback<OpenModalFn>(
    (id) => {
      setModals((prev) => {
        const modal = prev?.[id];

        if (!modal) {
          return prev;
        }

        return { ...prev, [id]: { ...modal, open: true } };
      });

      return { id };
    },
    [setModals]
  );

  const contextValue = useMemo(
    () => ({
      modals,
      openModal,
      handleClose,
      registerModal,
    }),
    [modals, openModal, handleClose, registerModal]
  );

  return <LayoutContext.Provider value={contextValue}>{children}</LayoutContext.Provider>;
};
