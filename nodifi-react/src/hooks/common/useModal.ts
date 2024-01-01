import { TypeOfModal } from '@/types';
import { useCallback, useEffect, useMemo } from 'react';
import { useLayoutContext } from './useLayoutContext';

export type UseModalReturn = [() => void, () => void, boolean];

export function useModal(id: TypeOfModal): UseModalReturn {
  const { modals, registerModal, openModal, handleClose } = useLayoutContext();

  if (!modals?.[id]) {
    registerModal(id);
  }

  useEffect(() => {
    return () => {
      delete modals?.[id];
    };
  }, [id, modals]);

  const open = useCallback(() => openModal(id), [id, openModal]);

  const close = useCallback(() => {
    handleClose(id);
  }, [id, handleClose]);

  const isOpen = useMemo(() => !!modals?.[id]?.open, [id, modals]);

  return [open, close, isOpen];
}
