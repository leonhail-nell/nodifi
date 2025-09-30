import { KnowledgeBaseChatLayout, KnowledgeBaseChatLayoutType } from '../constants/insights';

export const getValidKnowledgeBaseChatLayout = (layout: string | null): KnowledgeBaseChatLayoutType | undefined => {
  if (
    layout === KnowledgeBaseChatLayout.Fullscreen ||
    layout === KnowledgeBaseChatLayout.SideBySide ||
    layout === KnowledgeBaseChatLayout.Minimised
  ) {
    return layout as KnowledgeBaseChatLayoutType;
  }
  return undefined;
};
