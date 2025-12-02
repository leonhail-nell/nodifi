/// <reference types="@nodifi/types" />
// Components
export { AiChat } from './components/AiChat/AiChat.component';
export { ChatErrorMessage } from './components/AiChat/ChatErrorMessage.component';
export { KnowledgeBaseChatFeatureButton } from './components/AiChat/KnowledgeBaseChatFeatureButton.component';
export { LoadingDots } from './components/AiChat/LoadingDots.component';
export * from './components/NodifiInsights.component';
export { NodifiInsights } from './components/NodifiInsights.component';
export { NodifiInsightsCard } from './components/NodifiInsightsCard.component';

// Hooks
export { useConsoleInteraction } from './hooks/Console/useConsoleInteraction';
export { useConsoleInteractions } from './hooks/Console/useConsoleInteractions';
export { useDefaultPrompts } from './hooks/useDefaultPrompts';
export { useNodifiInsightsReportData } from './hooks/useNodifiInsightsReportData.hook';

// Utils
export { getValidKnowledgeBaseChatLayout } from './utils/isKnowledgeBaseChatLayout';
export { KnowledgeBaseChatHasSeenWelcomeStorageKey, KnowledgeBaseChatLayoutStorageKey } from './utils/storageKeys';

// Constants
export { ChatStatus, KnowledgeBaseChatLayout, UiMessageRole } from './constants/insights';
export type { KnowledgeBaseChatLayoutType } from './constants/insights';

// Providers
export { KnowledgeBaseChatProvider, useKnowledgeBaseChat } from './providers/KnowledgeBaseChatProvider';

// Types
export type { NodifiInsightsItem } from './types';

// Config
export { markdownComponents } from './config/reactMarkdown';

// Utils
export { getCsrfToken } from './utils/getCsrfToken';
