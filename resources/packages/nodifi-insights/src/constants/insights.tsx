import ThumbDown from '@mui/icons-material/ThumbDown';
import ThumbDownOutlined from '@mui/icons-material/ThumbDownOutlined';
import ThumbUp from '@mui/icons-material/ThumbUp';
import ThumbUpOutlined from '@mui/icons-material/ThumbUpOutlined';
import { InsightsEnumsFeedbackRating } from '@nodifi/types';

export const TextMaxLength = 65000;

export type KnowledgeBaseChatLayoutType = (typeof KnowledgeBaseChatLayout)[keyof typeof KnowledgeBaseChatLayout];

export const KnowledgeBaseChatLayout = {
  Fullscreen: 'fullscreen',
  SideBySide: 'sideBySide',
  Minimised: 'minimised',
} as const;

export const UiMessageRole = {
  User: 'user',
  Assistant: 'assistant',
  System: 'system',
} as const;

export const ChatStatus = {
  Submitted: 'submitted',
  Streaming: 'streaming',
  Ready: 'ready',
  Error: 'error',
} as const;

export const FeedbackIconMap = {
  [InsightsEnumsFeedbackRating.Helpful]: {
    filled: <ThumbUp color="success" fontSize="small" />,
    outlined: <ThumbUpOutlined color="success" fontSize="small" />,
  },
  [InsightsEnumsFeedbackRating.NotHelpful]: {
    filled: <ThumbDown color="error" fontSize="small" />,
    outlined: <ThumbDownOutlined color="error" fontSize="small" />,
  },
} as const;
