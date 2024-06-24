import { BaseDialog, BugFeedbackNavigationItem } from '@/components';
import useCookie from '@/hooks/common/useCookie';
import { BugReportOutlined, RateReviewOutlined } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';

export interface BugFeedbackButtonProps {
  featureRequestUrl?: string;
  bugReportUrl?: string;
}
const DataDogCookie = '_dd_s';

export const BugFeedbackButton = ({ featureRequestUrl, bugReportUrl }: BugFeedbackButtonProps) => {
  const [feedbackDialogOpen, setFeedbackDialogOpen] = useState(false);
  const sessionId = useCookie(DataDogCookie)('id');

  const openInNewTab = useCallback(
    (url?: string) => {
      setFeedbackDialogOpen(false);
      url && window.open(url, '_blank', 'noreferrer');
    },
    [setFeedbackDialogOpen]
  );

  return (
    <>
      <BugFeedbackNavigationItem
        onClick={() => setFeedbackDialogOpen(true)}
        title={'Bugs & Feedback'}
        icon={BugReportOutlined}
      />
      <BaseDialog
        title={'Bugs and Feedback'}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => setFeedbackDialogOpen(false),
          buttonProps: {
            variant: 'text',
            color: 'inherit',
          },
        }}
        open={feedbackDialogOpen}
        onClose={() => setFeedbackDialogOpen(false)}
      >
        <Stack spacing={2}>
          <Typography>Please select the type of feedback you would like to provide.</Typography>
          {sessionId && (
            <>
              <Typography>Please include your session ID for bug reports to help us replicate your issue.</Typography>
              <Typography color={'text.secondary'}>Session ID: {sessionId}</Typography>
            </>
          )}

          <Button
            variant={'outlined'}
            color={'info'}
            startIcon={<RateReviewOutlined color={'info'} />}
            onClick={() => openInNewTab(featureRequestUrl)}
          >
            Feature Request & Feedback
          </Button>
          <Button
            variant={'outlined'}
            color={'error'}
            startIcon={<BugReportOutlined color={'error'} />}
            onClick={() => openInNewTab(bugReportUrl)}
          >
            Bug Report
          </Button>
        </Stack>
      </BaseDialog>
    </>
  );
};
