import ContentCopy from '@mui/icons-material/ContentCopy';
import { IconButton, Stack, Tooltip } from '@mui/material';
import { InsightsEnumsFeedbackRating, TypeOfInsightsEnumsFeedbackRating } from '@nodifi/types';
import { UIMessage } from 'ai';
import { FeedbackButton } from './FeedbackButton.component';

type MessageFeedbackActionsProps = {
  message: UIMessage<App.Insights.Data.Responses.InteractionMessageMetadataData>;
  onClickFeedback: (rating: TypeOfInsightsEnumsFeedbackRating) => void;
  onClickCopyResponse: () => void;
  isSubmittingFeedback?: boolean;
};

export const MessageFeedbackActions = ({
  message,
  onClickFeedback,
  onClickCopyResponse,
  isSubmittingFeedback,
}: MessageFeedbackActionsProps) => {
  const currentRating = message.metadata?.rating;

  if (currentRating) {
    return (
      <Stack direction="row">
        <Tooltip
          title={currentRating === InsightsEnumsFeedbackRating.Helpful ? 'Good Response' : 'Bad Response'}
          placement={'top'}
        >
          <FeedbackButton
            rating={currentRating}
            selected
            onClick={() => onClickFeedback(currentRating)}
            disabled={isSubmittingFeedback}
          />
        </Tooltip>

        <Tooltip title="Copy Response" placement={'top'}>
          <IconButton size={'small'} onClick={onClickCopyResponse}>
            <ContentCopy fontSize={'small'} />
          </IconButton>
        </Tooltip>
      </Stack>
    );
  }

  return (
    <Stack direction="row">
      <Tooltip title="Good Response" placement={'top'}>
        <FeedbackButton
          rating={InsightsEnumsFeedbackRating.Helpful}
          onClick={() => onClickFeedback(InsightsEnumsFeedbackRating.Helpful)}
          disabled={isSubmittingFeedback}
        />
      </Tooltip>

      <Tooltip title="Bad Response" placement={'top'}>
        <FeedbackButton
          rating={InsightsEnumsFeedbackRating.NotHelpful}
          onClick={() => onClickFeedback(InsightsEnumsFeedbackRating.NotHelpful)}
          disabled={isSubmittingFeedback}
        />
      </Tooltip>

      <Tooltip title="Copy Response" placement={'top'}>
        <IconButton size={'small'} onClick={onClickCopyResponse}>
          <ContentCopy fontSize={'small'} />
        </IconButton>
      </Tooltip>
    </Stack>
  );
};
