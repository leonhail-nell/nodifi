import { useCallback, useEffect, useMemo } from 'react';
import { useLayoutProvider } from '../providers/LayoutProvider';
import { TypeOfModal } from '../types';

export type UseModalReturn = [() => void, () => void, boolean];

export function useModal(id: TypeOfModal): UseModalReturn {
  const { modals, registerModal, openModal, handleClose } = useLayoutProvider();

  useEffect(() => {
    if (!modals?.[id]) {
      registerModal(id);
    }

    return () => {
      delete modals?.[id];
    };
  }, [id, modals, registerModal]);

  const open = useCallback(() => openModal(id), [id, openModal]);

  const close = useCallback(() => {
    handleClose(id);
  }, [id, handleClose]);

  const isOpen = useMemo(() => !!modals?.[id]?.open, [id, modals]);

  return [open, close, isOpen];
}
