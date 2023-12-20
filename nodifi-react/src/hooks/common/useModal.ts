import { ModalOptions, TypeOfModalType } from '@/providers/LayoutProvider.types';
import { createId } from '@/utils';
import { ReactElement, useCallback, useEffect, useRef } from 'react';
import { useLayoutContext } from './useLayoutContext';

export function useModal<T extends TypeOfModalType>(
  component: ReactElement,
  type: T,
  options: ModalOptions<typeof type>
) {
  const { createModal, handleClose, updateModalOptions } = useLayoutContext();
  const id = useRef(createId());

  useEffect(() => {
    updateModalOptions(id.current, options);
  }, [id, options, updateModalOptions]);

  const open = useCallback(
    () => createModal(id.current, component, type, options),
    [id, component, type, createModal, options]
  );

  const close = useCallback(() => handleClose(id.current), [handleClose, id]);

  return { open, close };
}
