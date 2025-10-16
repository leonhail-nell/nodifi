/// <reference types="@nodifi/types" />
// Components
export { AiChat } from './components/AiChat/AiChat.component';
export { KnowledgeBaseChatFeatureButton } from './components/AiChat/KnowledgeBaseChatFeatureButton.component';
export { NodifiInsights } from './components/NodifiInsights.component';
export { NodifiInsightsCard } from './components/NodifiInsightsCard.component';

// Hooks
export { useNodifiInsightsReportData } from './hooks/useNodifiInsightsReportData.hook';

// Utils
export { getValidKnowledgeBaseChatLayout } from './utils/isKnowledgeBaseChatLayout';
export { KnowledgeBaseChatHasSeenWelcomeStorageKey, KnowledgeBaseChatLayoutStorageKey } from './utils/storageKeys';

// Constants
export { KnowledgeBaseChatLayout } from './constants/insights';
export type { KnowledgeBaseChatLayoutType } from './constants/insights';

// Providers
export { KnowledgeBaseChatProvider, useKnowledgeBaseChat } from './providers/KnowledgeBaseChatProvider';

export type { NodifiInsightsItem } from './types';
