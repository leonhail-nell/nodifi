import ThumbDown from '@mui/icons-material/ThumbDown';
import ThumbUp from '@mui/icons-material/ThumbUp';
import { IconButton, Stack } from '@mui/material';
import { InsightsEnumsFeedbackRating, TypeOfInsightsEnumsFeedbackRating } from '@nodifi/types';
import { UIMessage } from 'ai';

export type MessageFeedbackActionsProps = {
  message: UIMessage<App.Insights.Data.Responses.InteractionMessageMetadataData>;
  editingMessageId?: string;
  feedbackType?: TypeOfInsightsEnumsFeedbackRating | null;
  onClickFeedback: (messageId: string, rating: TypeOfInsightsEnumsFeedbackRating) => void;
  isSubmittingFeedback?: boolean;
};

export const MessageFeedbackActions = ({
  message,
  feedbackType,
  onClickFeedback,
  isSubmittingFeedback,
}: MessageFeedbackActionsProps) => {
  if (message.metadata?.rating) {
    return (
      <Stack padding={1}>
        {message.metadata.rating === InsightsEnumsFeedbackRating.Helpful ? (
          <ThumbUp fontSize={'small'} />
        ) : (
          <ThumbDown fontSize={'small'} />
        )}
      </Stack>
    );
  }

  return (
    <Stack direction={'row'} spacing={0.5} padding={0.5}>
      <IconButton
        size={'small'}
        disabled={isSubmittingFeedback}
        sx={(theme) => ({
          backgroundColor:
            feedbackType === InsightsEnumsFeedbackRating.Helpful ? theme.palette.grey[400] : 'transparent',
        })}
        onClick={() => onClickFeedback(message.id, InsightsEnumsFeedbackRating.Helpful)}
      >
        <ThumbUp fontSize={'small'} />
      </IconButton>

      <IconButton
        size={'small'}
        disabled={isSubmittingFeedback}
        sx={(theme) => ({
          backgroundColor:
            feedbackType === InsightsEnumsFeedbackRating.NotHelpful ? theme.palette.grey[400] : 'transparent',
        })}
        onClick={() => onClickFeedback(message.id, InsightsEnumsFeedbackRating.NotHelpful)}
      >
        <ThumbDown fontSize={'small'} />
      </IconButton>
    </Stack>
  );
};
