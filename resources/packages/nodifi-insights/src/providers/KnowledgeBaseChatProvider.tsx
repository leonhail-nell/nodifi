import { useAuth } from '@nodifi/auth';
import { createContext, ReactNode, useCallback, useContext, useMemo, useState } from 'react';
import { KnowledgeBaseChatLayout, KnowledgeBaseChatLayoutType } from '../constants/insights';
import { getValidKnowledgeBaseChatLayout } from '../utils/isKnowledgeBaseChatLayout';
import { KnowledgeBaseChatHasSeenWelcomeStorageKey, KnowledgeBaseChatLayoutStorageKey } from '../utils/storageKeys';

type KnowledgeBaseChatContextType = {
  layout: KnowledgeBaseChatLayoutType;
  isFullscreen: boolean;
  isMinimised: boolean;
  hasSeenWelcome: boolean;
  hasExistingConversation: boolean;
  setHasExistingConversation: (value: boolean) => void;
  handleSetSeenWelcome: () => void;
  handleFullscreen: () => void;
  handleExitFullscreen: () => void;
  handleClose: () => void;
  handleOpen: () => void;
};

const KnowledgeBaseChatContext = createContext<KnowledgeBaseChatContextType | undefined>(undefined);

export const KnowledgeBaseChatProvider = ({ children }: { children: ReactNode }) => {
  const { user } = useAuth();

  const layoutStorageKey = KnowledgeBaseChatLayoutStorageKey(user?.id ?? 'unknown');
  const storedLayout = window.localStorage.getItem(layoutStorageKey);
  const [layout, setLayout] = useState<KnowledgeBaseChatLayoutType>(
    getValidKnowledgeBaseChatLayout(storedLayout) ?? KnowledgeBaseChatLayout.Fullscreen
  );
  const [hasExistingConversation, setHasExistingConversation] = useState(false);

  const hasSeenWelcomeStorageKey = KnowledgeBaseChatHasSeenWelcomeStorageKey(user?.id ?? 'unknown');
  const storedHasSeenWelcome = window.localStorage.getItem(hasSeenWelcomeStorageKey);
  const [hasSeenWelcome, setHasSeenWelcome] = useState(!!storedHasSeenWelcome);

  const updateLayout = useCallback(
    (newLayout: KnowledgeBaseChatLayoutType) => {
      setLayout(newLayout);
      window.localStorage.setItem(layoutStorageKey, newLayout);
    },
    [layoutStorageKey]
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
    setHasExistingConversation(false);
  }, [updateLayout, setHasExistingConversation]);

  const handleSetSeenWelcome = useCallback(() => {
    if (!hasSeenWelcome) {
      setHasSeenWelcome(true);
      window.localStorage.setItem(hasSeenWelcomeStorageKey, 'true');
    }
  }, [hasSeenWelcomeStorageKey, hasSeenWelcome]);

  const isFullscreen = useMemo(() => layout === KnowledgeBaseChatLayout.Fullscreen, [layout]);
  const isMinimised = useMemo(() => layout === KnowledgeBaseChatLayout.Minimised, [layout]);

  const value = useMemo(
    () => ({
      layout,
      isFullscreen,
      isMinimised,
      hasSeenWelcome,
      hasExistingConversation,
      setHasExistingConversation,
      handleFullscreen,
      handleExitFullscreen,
      handleClose,
      handleOpen,
      handleSetSeenWelcome,
    }),
    [
      layout,
      isFullscreen,
      isMinimised,
      hasSeenWelcome,
      hasExistingConversation,
      setHasExistingConversation,
      handleFullscreen,
      handleExitFullscreen,
      handleClose,
      handleOpen,
      handleSetSeenWelcome,
    ]
  );

  return <KnowledgeBaseChatContext.Provider value={value}>{children}</KnowledgeBaseChatContext.Provider>;
};

export const useKnowledgeBaseChat = () => {
  const context = useContext(KnowledgeBaseChatContext);

  if (!context) {
    throw new Error('useKnowledgeBaseChat must be used within KnowledgeBaseChatProvider');
  }

  return context;
};
