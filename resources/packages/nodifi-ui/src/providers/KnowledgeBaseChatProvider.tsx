import { useAuth } from '@nodifi/auth';
import {
  getValidKnowledgeBaseChatLayout,
  KnowledgeBaseChatLayout,
  KnowledgeBaseChatLayoutStorageKey,
  KnowledgeBaseChatLayoutType,
} from '@nodifi/insights';
import { createContext, ReactNode, useCallback, useContext, useMemo, useState } from 'react';

type KnowledgeBaseChatContextType = {
  layout: KnowledgeBaseChatLayoutType;
  isFullscreen: boolean;
  isMinimised: boolean;
  handleFullscreen: () => void;
  handleExitFullscreen: () => void;
  handleClose: () => void;
  handleOpen: () => void;
};

const KnowledgeBaseChatContext = createContext<KnowledgeBaseChatContextType | undefined>(undefined);

export const useKnowledgeBaseChat = () => {
  const context = useContext(KnowledgeBaseChatContext);

  if (!context) {
    throw new Error('useKnowledgeBaseChat must be used within KnowledgeBaseChatProvider');
  }

  return context;
};

export const KnowledgeBaseChatProvider = ({ children }: { children: ReactNode }) => {
  const { user } = useAuth();
  const storageKey = KnowledgeBaseChatLayoutStorageKey(user?.id ?? 'unknown');
  const storedLayout = window.localStorage.getItem(storageKey);

  const [layout, setLayout] = useState<KnowledgeBaseChatLayoutType>(
    getValidKnowledgeBaseChatLayout(storedLayout) ?? KnowledgeBaseChatLayout.SideBySide
  );

  const updateLayout = useCallback(
    (newLayout: KnowledgeBaseChatLayoutType) => {
      setLayout(newLayout);
      window.localStorage.setItem(storageKey, newLayout);
    },
    [storageKey]
  );

  const handleFullscreen = useCallback(() => {
    updateLayout(KnowledgeBaseChatLayout.Fullscreen);
  }, [updateLayout]);

  const handleExitFullscreen = useCallback(() => {
    updateLayout(KnowledgeBaseChatLayout.SideBySide);
  }, [updateLayout]);

  const handleClose = useCallback(() => {
    updateLayout(KnowledgeBaseChatLayout.Minimised);
  }, [updateLayout]);

  const handleOpen = useCallback(() => {
    updateLayout(KnowledgeBaseChatLayout.SideBySide);
  }, [updateLayout]);

  const isFullscreen = useMemo(() => layout === KnowledgeBaseChatLayout.Fullscreen, [layout]);
  const isMinimised = useMemo(() => layout === KnowledgeBaseChatLayout.Minimised, [layout]);

  const value = useMemo(
    () => ({
      layout,
      isFullscreen,
      isMinimised,
      handleFullscreen,
      handleExitFullscreen,
      handleClose,
      handleOpen,
    }),
    [layout, isFullscreen, isMinimised, handleFullscreen, handleExitFullscreen, handleClose, handleOpen]
  );

  return <KnowledgeBaseChatContext.Provider value={value}>{children}</KnowledgeBaseChatContext.Provider>;
};
