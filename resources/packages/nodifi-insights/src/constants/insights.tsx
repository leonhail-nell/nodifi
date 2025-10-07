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

export const AiPrimaryColour = '#4E47D1';
export const AiSecondaryColour = '#110F3D';

export const AiBlue = {
  50: '#EFEFFB',
  100: '#E3E2F8',
  200: '#C4C2F0',
  300: '#9D99E5',
  400: '#7570DB',
  500: '#4E47D1',
  600: '#342EB8',
  700: '#29248F',
  800: '#1D1A66',
  900: '#110F3D',
};

export const AiBoxShadow = {
  primary: '0 6px 16px -8px rgba(69, 63, 199, 0.80)',
  primaryLarge: '0 6px 32px -12px rgba(69, 63, 199, 0.80)',
  grey: '0 6px 16px -8px rgba(0, 0, 0, 0.70)',
  greyLarge: '0 6px 32px -12px rgba(0, 0, 0, 0.70)',
};

export const AiGradient = {
  background: `radial-gradient(50% 50% at 50% 50%, ${AiBlue[100]} 0%, ${AiBoxShadow.grey} 100%)`,
};
