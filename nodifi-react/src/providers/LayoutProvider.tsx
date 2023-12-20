import { BaseDialog, BaseDrawer } from '@/components';
import { useTheme } from '@mui/material/styles';
import { ReactElement, createContext, useCallback, useEffect, useMemo, useState } from 'react';
import {
  CreateModalFn,
  LayoutProviderContext,
  LayoutProviderProps,
  Modal,
  ModalOptions,
  TypeOfModalType,
} from './LayoutProvider.types';

export const LayoutContext = createContext<LayoutProviderContext | null>(null);

export const LayoutProvider = ({ children }: LayoutProviderProps): ReactElement => {
  const [modals, setModals] = useState<{ [key: string]: Modal<TypeOfModalType> }>({});
  const [openQueue, setOpenQueue] = useState<string[]>([]);
  const [closeQueue, setCloseQueue] = useState<string[]>([]);
  const theme = useTheme();

  const handleDestroy = useCallback(
    (id: string) => {
      const transitionDuration = modals[id]?.options.modalProps?.transitionDuration;

      let duration;
      if (typeof transitionDuration === 'object') {
        duration = transitionDuration.exit;
      } else {
        duration = transitionDuration ?? theme.transitions.duration.leavingScreen;
      }

      // Delay destroying the modal so that the transition animation can finish
      setTimeout(() => {
        setModals((prev) => {
          delete prev.id;
          return prev;
        });
      }, duration);
    },
    [modals, theme]
  );

  const handleClose = useCallback(
    (id: string) => {
      setModals((prev) => {
        const currentModal = prev[id];
        if (!currentModal) return prev;
        currentModal.open = false;
        return prev;
      });
      setCloseQueue((prev) => [...prev, id]);
    },
    [setModals]
  );

  const handleOpen = useCallback(
    (id: string) => {
      const currentModal = modals[id];
      if (!currentModal) return;
      currentModal.open = true;

      setModals((prev) => {
        delete prev.id;
        return prev;
      });
    },
    [modals]
  );

  const updateModalOptions = useCallback((id: string, newOptions: ModalOptions<TypeOfModalType>) => {
    setModals((prevModals) => {
      const currentModal = prevModals[id];
      if (!currentModal) return prevModals;
      currentModal.options = { ...currentModal.options, ...newOptions };
      return { ...prevModals, [id]: currentModal };
    });
  }, []);

  useEffect(() => {
    const [id, ...rest] = openQueue;
    if (!id) return;
    handleOpen(id);
    setOpenQueue(rest);
  }, [openQueue, handleOpen, setOpenQueue]);

  useEffect(() => {
    const [id, ...rest] = closeQueue;
    if (!id) return;
    handleDestroy(id);
    setCloseQueue(rest);
  }, [closeQueue, handleDestroy, setCloseQueue]);

  const createModal = useCallback<CreateModalFn>(
    (id, component, type, options) => {
      const modal = {
        id,
        component,
        open: false,
        type,
        options,
      };

      setModals((prev) => ({ ...prev, [id]: modal }));
      setOpenQueue((prev) => [...prev, id]);

      return { id };
    },
    [setModals, setOpenQueue]
  );

  const contextValue = useMemo(
    () => ({
      createModal,
      handleClose,
      updateModalOptions,
    }),
    [createModal, handleClose, updateModalOptions]
  );

  const renderModals = useCallback(() => {
    return Object.keys(modals).map((id) => {
      const currentModal = modals[id];
      if (!currentModal) return;
      const {
        type,
        component,
        open,
        options: { actions, actionsSx, title, modalProps },
      } = currentModal;

      if (type === 'drawer') {
        return (
          <BaseDrawer
            key={id}
            title={title}
            onClose={() => handleClose(id)}
            actions={actions}
            actionsSx={actionsSx}
            anchor={'right'}
            open={open}
            ModalProps={{
              onClose: () => handleClose(id),
            }}
            {...modalProps}
          >
            {component}
          </BaseDrawer>
        );
      }

      if (type === 'dialog') {
        return (
          <BaseDialog
            key={id}
            title={title}
            onClose={() => handleClose(id)}
            actions={actions}
            actionsSx={actionsSx}
            open={open}
            {...modalProps}
          >
            {component}
          </BaseDialog>
        );
      }
    });
  }, [modals, handleClose]);

  return (
    <LayoutContext.Provider value={contextValue}>
      {children}
      {renderModals()}
    </LayoutContext.Provider>
  );
};
