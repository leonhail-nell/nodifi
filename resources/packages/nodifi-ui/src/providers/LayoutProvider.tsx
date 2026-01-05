import { useMediaQuery } from '@mui/material';
import {
  ReactElement,
  ReactNode,
  createContext,
  useCallback,
  useContext,
  useLayoutEffect,
  useMemo,
  useState,
} from 'react';
import { Modal } from '../constants';

type KeyOfModal = keyof typeof Modal;
export type TypeOfModal = (typeof Modal)[KeyOfModal];
type Modals = {
  [key in TypeOfModal]: IModal;
};
type OpenModalFn = (id: TypeOfModal) => void;
type CloseModalFn = (id: TypeOfModal) => void;
type RegisterModalFn = (id: TypeOfModal) => void;

interface LayoutProviderContext {
  navigationControl: {
    isNavigationOpen: boolean;
    handleOpenNavigation: (open: boolean) => void;
  };
  applicationBarControl: {
    isApplicationBarOpen: boolean;
    handleOpenApplicationBar: (open: boolean) => void;
  };
  modals?: Modals;
  openModal: OpenModalFn;
  handleClose: CloseModalFn;
  registerModal: RegisterModalFn;
}
interface LayoutProviderProps {
  children: ReactNode;
}
interface IModal {
  id: string;
  open: boolean;
}

const LayoutContext = createContext<LayoutProviderContext | null>(null);

export const LayoutProvider = ({ children }: LayoutProviderProps): ReactElement => {
  const isLargeOrSmaller = useMediaQuery((theme) => theme.breakpoints.down('lg'));
  const [isNavigationOpen, setIsNavigationOpen] = useState(false);
  const [isApplicationBarOpen, setIsApplicationBarOpen] = useState(false);
  const [modals, setModals] = useState<Modals>();

  const handleOpenNavigation = useCallback(
    (open: boolean) => {
      if (isLargeOrSmaller) {
        setIsApplicationBarOpen(false);
      }

      setIsNavigationOpen(open);
    },
    [isLargeOrSmaller]
  );

  const handleOpenApplicationBar = useCallback(
    (open: boolean) => {
      if (isLargeOrSmaller) {
        setIsNavigationOpen(false);
      }

      setIsApplicationBarOpen(open);
    },
    [isLargeOrSmaller]
  );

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

  useLayoutEffect(() => {
    if (isLargeOrSmaller) {
      setIsNavigationOpen(false);
      setIsApplicationBarOpen(false);
    }
  }, [isLargeOrSmaller]);

  const contextValue = useMemo(
    () => ({
      modals,
      openModal,
      handleClose,
      registerModal,
      navigationControl: {
        isNavigationOpen,
        handleOpenNavigation,
      },
      applicationBarControl: {
        isApplicationBarOpen,
        handleOpenApplicationBar,
      },
    }),
    [
      modals,
      isNavigationOpen,
      isApplicationBarOpen,
      handleOpenNavigation,
      handleOpenApplicationBar,
      openModal,
      handleClose,
      registerModal,
    ]
  );

  return <LayoutContext.Provider value={contextValue}>{children}</LayoutContext.Provider>;
};

export const useLayoutProvider = () => {
  const context = useContext(LayoutContext) as LayoutProviderContext | null;

  if (!context) {
    throw new Error('useLayoutProvider must be used within a LayoutProvider');
  }

  return context;
};
