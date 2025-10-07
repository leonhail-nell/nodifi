import Clear from '@mui/icons-material/Clear';
import { Button, IconButton, InputBase, Stack, Typography } from '@mui/material';
import { EasingValue, Motion } from '@nodifi/ui';
import { useState } from 'react';

export type MessageFeedbackFormProps = {
  editPaneRef: React.RefObject<HTMLDivElement>;
  onClose: () => void;
  onSubmit: (comment: string) => void;
  isSubmitting?: boolean;
  isOpen?: boolean;
};

export const MessageFeedbackForm = ({
  editPaneRef,
  onClose,
  onSubmit,
  isSubmitting,
  isOpen,
}: MessageFeedbackFormProps) => {
  const [comment, setComment] = useState('');

  const handleSubmit = () => {
    onSubmit(comment);
  };

  return (
    <Motion
      type={'grow'}
      animate={!!isOpen}
      value={'120px'}
      initial={{ height: '0px' }}
      style={{ overflow: 'hidden' }}
      ease={EasingValue.Spring}
    >
      <Stack
        padding={1}
        sx={(theme) => ({
          borderRadius: 2,
          marginTop: 0.5,
          borderColor: theme.palette.grey[300],
          borderWidth: 1,
          borderStyle: 'solid',
          backgroundColor: 'white',
        })}
      >
        <Stack justifyContent={'space-between'} alignItems={'center'} direction={'row'}>
          <Typography color={'textPrimary'} variant={'small'}>
            Help us improve this response:
          </Typography>

          <IconButton size={'small'} onClick={onClose} disabled={isSubmitting}>
            <Clear fontSize={'small'} />
          </IconButton>
        </Stack>

        <InputBase
          inputRef={editPaneRef}
          sx={{ paddingLeft: 0.5 }}
          value={comment}
          onChange={(e) => setComment(e.target.value)}
          disabled={isSubmitting}
          placeholder="Your feedback..."
        />

        <Stack direction={'row-reverse'}>
          <Button variant={'light'} size={'small'} onClick={handleSubmit} loading={isSubmitting}>
            Submit Feedback
          </Button>
        </Stack>
      </Stack>
    </Motion>
  );
};
