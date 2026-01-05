import { Box, Stack } from '@mui/material';
import { TypeOfInsightsEnumsFeedbackRating } from '@nodifi/types';
import { UIMessage } from 'ai';
import { Fragment, RefObject } from 'react';
import { Streamdown } from 'streamdown';
import { markdownComponents } from '../../config/reactMarkdown';
import { ChatStatus, UiMessageRole } from '../../constants/insights';
import { ChatErrorMessage } from './ChatErrorMessage.component';
import { LoadingDots } from './LoadingDots.component';
import { MessageFeedbackActions } from './MessageFeedbackActions';
import { MessageFeedbackForm } from './MessageFeedbackForm';

type AiChatMessagesProps = {
  messages: UIMessage<App.Insights.Data.Responses.InteractionMessageMetadataData>[];
  status: string;
  editingMessageId?: string;
  editPaneRef: RefObject<HTMLDivElement | null>;
  isPending: boolean;
  onClickFeedback: (messageId: string, rating: TypeOfInsightsEnumsFeedbackRating) => void;
  onCloseEditPane: () => void;
  onUpdateFeedback: (comment: string) => void;
  onRetry: () => void;
};

export const AiChatMessages = ({
  messages,
  status,
  editingMessageId,
  editPaneRef,
  isPending,
  onClickFeedback,
  onCloseEditPane,
  onUpdateFeedback,
  onRetry,
}: AiChatMessagesProps) => {
  return (
    <Stack id={'scrollable-area'} spacing={1}>
      {messages.map((message, index) => {
        if (message.role === UiMessageRole.User) {
          return message.parts.map(
            (part, index) =>
              part.type === 'text' && (
                <Box
                  key={index}
                  padding={1.5}
                  sx={(theme) => ({
                    backgroundColor: theme.palette.grey[200],
                    borderRadius: 1,
                    marginLeft: 2,
                    whiteSpace: 'pre-wrap',
                    wordBreak: 'break-word',
                  })}
                >
                  {part.text}
                </Box>
              )
          );
        }

        if (message.role === UiMessageRole.Assistant) {
          return (
            <Fragment key={message.id}>
              {message.parts.map(
                (part, index) =>
                  part.type === 'text' && (
                    <Box key={index} marginRight={8} marginY={1}>
                      <Streamdown components={markdownComponents}>{part.text}</Streamdown>
                    </Box>
                  )
              )}

              {(status === ChatStatus.Ready || messages.length - 1 !== index) && (
                <MessageFeedbackActions
                  message={message}
                  onClickCopyResponse={() => {
                    if (message.parts[0]?.type === 'text') {
                      navigator.clipboard.writeText(message.parts[0].text);
                    }
                  }}
                  onClickFeedback={(rating) => onClickFeedback(message.id, rating)}
                />
              )}

              <MessageFeedbackForm
                isOpen={editingMessageId === message.id}
                editPaneRef={editingMessageId === message.id ? editPaneRef : undefined}
                onClose={onCloseEditPane}
                onSubmit={onUpdateFeedback}
                isSubmitting={isPending}
                rating={message.metadata?.rating}
              />
            </Fragment>
          );
        }
        return null;
      })}

      {status === ChatStatus.Submitted && <LoadingDots />}

      {status === ChatStatus.Error && <ChatErrorMessage onRetry={onRetry} />}
    </Stack>
  );
};
