import { BaseDialog } from '@/components';
import { Modal } from '@/constants';
import { useApplication, useCurrentUser, useModal } from '@/hooks';
import useCookie from '@/hooks/common/useCookie';
import { NodifiEnumValuesApplicationType } from '@/types/enums';
import BugReportOutlined from '@mui/icons-material/BugReportOutlined';
import RateReviewOutlined from '@mui/icons-material/RateReviewOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useParams } from 'react-router-dom';

const DataDogCookie = '_dd_s';

export const BugFeedbackDialog = () => {
  const [, close, isOpen] = useModal(Modal.BugFeedbackDialog);
  const sessionId = useCookie(DataDogCookie)('id');
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const { data } = useCurrentUser();

  const featureRequestUrl = useMemo(() => {
    const params = new URLSearchParams({
      'First Name': data?.user.firstName ?? '',
      Email: data?.user.email ?? '',
      Mobile: data?.user.phone ?? '',
      Group: data?.user.defaultGroup?.id ?? '',
    });

    switch (applicationData?.applicationType) {
      case NodifiEnumValuesApplicationType.CommercialLending:
        return 'https://mycrm.canny.io/commercial-credit-papers';
      default:
        return `https://forms.clickup.com/36826178/f/133v22-377696/RC6NGLZ7V41NY728ZZ?${params.toString()}`;
    }
  }, [applicationData?.applicationType, data?.user]);

  const bugReportUrl = useMemo(() => {
    const params = new URLSearchParams({
      'Contact Name': data?.user.name ?? '',
      'Contact Email': data?.user.email ?? '',
      'Contact Mobile': data?.user.phone ?? '',
      Group: data?.user.defaultGroup?.id ?? '',
      'Application Id': application ?? '',
      'Session Id': sessionId ?? '',
    });

    switch (applicationData?.applicationType) {
      case NodifiEnumValuesApplicationType.CommercialLending:
        return 'https://forms.clickup.com/36826178/f/133v22-198496/2DSKWXORBFP636S0AY';
      default:
        return `https://forms.clickup.com/36826178/f/133v22-377676/4PVO4LHKMFMJ7921IX?${params.toString()}`;
    }
  }, [application, applicationData?.applicationType, data?.user, sessionId]);

  const openInNewTab = useCallback(
    (url?: string) => {
      close();

      if (url) {
        window.open(url, '_blank', 'noreferrer');
      }
    },
    [close]
  );

  return (
    <BaseDialog
      title={'Bugs and Feedback'}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={close}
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
  );
};
