import Replay from '@mui/icons-material/Replay';
import WarningAmberOutlined from '@mui/icons-material/WarningAmberOutlined';
import { Box, Button, CircularProgress, Stack, Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { RefObject } from 'react';
import { Link } from 'react-router';
import { DocumentCollectionFinishStates, TypeOfDocumentCollectionFinishStates } from '../../constants';
import { usePlatformContext } from '../../providers';
import { UploadedDocumentCollectionSubject } from '../../types';
import { Motion } from '../common/Motion';
import { UploadDocumentFile } from './UploadDocumentFile.component';

interface DocumentCollectionFinishProps {
  application?: string;
  subjects: UploadedDocumentCollectionSubject[];
  onReselectFiles: () => void;
  progress: number;
  state: TypeOfDocumentCollectionFinishStates;
  scrollRef: RefObject<HTMLDivElement | null>;
}

export const DocumentCollectionFinish = ({
  application,
  subjects,
  onReselectFiles,
  progress,
  state,
  scrollRef,
}: DocumentCollectionFinishProps) => {
  const { isCustomerPortal } = usePlatformContext();

  return (
    <Stack
      spacing={4}
      flexGrow={1}
      justifyContent={state === DocumentCollectionFinishStates.finished ? 'center' : 'flex-start'}
    >
      {state !== DocumentCollectionFinishStates.finished &&
        subjects.map((subject, i) => (
          <Stack pt={4} spacing={3} key={i}>
            <Typography variant="h4">{subject.title}</Typography>

            {subject.documents.map((document, j) => (
              <Stack spacing={2} key={j}>
                <Typography variant="body2">{document.title}</Typography>

                <Stack spacing={2}>
                  {document.files.map((file, k) => (
                    <Motion key={k} type="slideAndFadeIn" animate={true} initial={{ translateX: -5, opacity: 0 }}>
                      <UploadDocumentFile
                        displayStatusIcon
                        file={file.file}
                        uploadProgress={file.state === 'uploading' ? progress : undefined}
                        errorMessage={file.error}
                      />
                    </Motion>
                  ))}
                </Stack>
              </Stack>
            ))}
          </Stack>
        ))}

      {state === DocumentCollectionFinishStates.finishing && (
        <Box bgcolor={'grey.50'} p={2} mb={2}>
          <Stack spacing={2} alignItems="center">
            <Typography variant="h5">Finishing Upload...</Typography>

            <CircularProgress />
          </Stack>
        </Box>
      )}

      {state === DocumentCollectionFinishStates.finishedWithFailures && (
        <Box bgcolor={'grey.50'} p={2} mb={2}>
          <Stack spacing={2} alignItems="center">
            <Typography variant="h5">Upload Finished</Typography>

            <WarningAmberOutlined color="warning" />

            <Typography align="center">
              There was a problem uploading one or more of your files. Please try uploading the failed files again. If
              you continue to have issues, contact your broker.
            </Typography>

            <Typography align="center">
              <Typography variant="body2" component="span">
                Please note:
              </Typography>{' '}
              Successful files have been sent to your broker and do not need to be sent again.
            </Typography>

            <Button onClick={onReselectFiles} variant="contained" startIcon={<Replay />} color="primary">
              Re-select Files
            </Button>
          </Stack>
        </Box>
      )}

      {state === DocumentCollectionFinishStates.finished && (
        <Motion
          key="finished"
          type="slideAndFadeIn"
          animate={true}
          initial={{ translateY: 100, opacity: 0 }}
          style={{ display: 'flex', height: '100%', justifyContent: 'center' }}
        >
          <Stack height="100%" spacing={2} justifyContent={'center'}>
            <Typography variant="h3">Thank You!</Typography>

            <Typography>
              {isCustomerPortal
                ? 'Your documents have been uploaded successfully.'
                : 'Your documents have been uploaded successfully. You may now close this window.'}
            </Typography>

            {isCustomerPortal && !!application && (
              <Box display={'flex'} justifyContent={'start'}>
                <Button
                  component={Link}
                  to={paths.applications.application.href(application)}
                  variant={'contained'}
                  color={'primary'}
                >
                  Back to application
                </Button>
              </Box>
            )}
          </Stack>
        </Motion>
      )}

      {state !== DocumentCollectionFinishStates.finished && <Box mt={8} ref={scrollRef} />}
    </Stack>
  );
};
