import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import OpenInNewIcon from '@mui/icons-material/OpenInNew';
import Sync from '@mui/icons-material/Sync';
import {
  Accordion,
  AccordionDetails,
  AccordionSummary,
  Box,
  Chip,
  List,
  ListItem,
  ListItemText,
  Stack,
  Typography,
} from '@mui/material';
import { NodifiEnumValuesLenderSubmissionStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { Link } from 'react-router-dom';
import { BaseDrawer, KeyValue, LayoutGrid, Motion } from '../../../components';
import { DateFormat, Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { LenderSubmissionDataWithResponseType } from '../../../types';

export interface SubmissionDetailsDrawerProps {
  submission: LenderSubmissionDataWithResponseType | null;
}

export const SubmissionDetailsDrawer = ({ submission }: SubmissionDetailsDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.SubmissionDetailsDrawer);

  const submissionErrors = useMemo(() => {
    if (submission?.submissionResponse?.errors) {
      return Object.values(submission.submissionResponse.errors).map((error) => error.map((message) => message));
    }
    return [];
  }, [submission]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Submission Details'}
      onClose={() => close()}
      size={{ xs: '100%', md: '50%', lg: '40%' }}
      secondaryAction={{
        text: 'Close',
        onClick: () => close(),
        buttonProps: {
          variant: 'light',
        },
      }}
    >
      {submission && (
        <Stack spacing={2}>
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 12, md: 6 }}>
            <Stack spacing={2} flexDirection={'row'} alignItems={'center'}>
              <Typography variant="body2">Submission Status:</Typography>
              <Chip
                icon={
                  submission.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionDispatched ? (
                    <Motion type="spin" animate={true}>
                      <Sync color="info" sx={{ display: 'block' }} />
                    </Motion>
                  ) : undefined
                }
                size="small"
                variant={
                  submission.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful
                    ? 'success'
                    : submission.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionFailed
                      ? 'error'
                      : 'info'
                }
                label={submission.statusLabel}
              />
            </Stack>
            {submission.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful &&
              submission.lenderPortalLink && (
                <Link to={submission.lenderPortalLink} target="_blank">
                  <Stack
                    spacing={1}
                    flexDirection={'row'}
                    alignItems={'center'}
                    justifyContent={{ sm: 'flex-start', md: 'flex-end' }}
                  >
                    <Typography color="info" sx={{ textDecoration: 'underline' }}>
                      Open Lender Portal
                    </Typography>
                    <OpenInNewIcon color="info" />
                  </Stack>
                </Link>
              )}
          </LayoutGrid>
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
            <KeyValue keyText={'Lender'} valueText={submission.lender.name} />
            <KeyValue keyText={'Lender Application ID'} valueText={submission.externalReference} />
          </LayoutGrid>
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12 }}>
            <KeyValue
              keyText={'Submitted By'}
              valueText={
                submission?.submittedBy ? `${submission?.submittedBy?.name} (${submission?.submittedBy?.email})` : '-'
              }
            />
            <KeyValue
              keyText={'Broker Credentials'}
              valueText={submission?.owner ? `${submission?.owner?.name} (${submission?.owner?.email})` : '-'}
            />
            <KeyValue
              keyText={'Date Submitted'}
              valueText={submission.createdAt && format(submission.createdAt, DateFormat.DAY_MONTH_YEAR_TIME)}
            />
          </LayoutGrid>

          {submission.systemSubmissionReference && (
            <Box p={2} bgcolor={'grey.50'} borderRadius={1}>
              <Typography variant="small" color="textSecondary">
                System submission reference {submission.systemSubmissionReference}
              </Typography>
            </Box>
          )}

          {submission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionFailed && (
            <Stack spacing={2}>
              <Typography variant="h6">Submission Response</Typography>
              {submissionErrors.length > 0 ? (
                <List sx={{ pl: 2 }}>
                  {submissionErrors.map((error, index) => (
                    <ListItem
                      key={index}
                      sx={(theme) => ({
                        display: 'list-item',
                        listStyleType: 'disc',
                        color: theme.palette.error.main,
                        p: 0,
                      })}
                    >
                      <ListItemText>
                        <Typography color="error">{error}</Typography>
                      </ListItemText>
                    </ListItem>
                  ))}
                </List>
              ) : submission.failureReason ? (
                <Accordion>
                  <AccordionSummary expandIcon={<ExpandMoreIcon />}>{submission.failureReason}</AccordionSummary>
                  <AccordionDetails>
                    <Box p={2} bgcolor={'grey.50'} borderRadius={1}>
                      <Typography variant="small" color="error" sx={{ wordBreak: 'break-word' }}>
                        {JSON.stringify(submission?.submissionResponse)}
                      </Typography>
                    </Box>
                  </AccordionDetails>
                </Accordion>
              ) : (
                <Box p={2} bgcolor={'grey.50'} borderRadius={1}>
                  <Typography variant="small" color="error" sx={{ wordBreak: 'break-word' }}>
                    {JSON.stringify(submission?.submissionResponse)}
                  </Typography>
                </Box>
              )}
            </Stack>
          )}
        </Stack>
      )}
    </BaseDrawer>
  );
};
