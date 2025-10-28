import OpenInNewIcon from '@mui/icons-material/OpenInNew';
import {
  Alert,
  AlertTitle,
  Box,
  Chip,
  CircularProgress,
  List,
  ListItem,
  ListItemText,
  Stack,
  Typography,
} from '@mui/material';
import { NodifiEnumValuesLenderSubmissionStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { isEmpty } from 'lodash';
import { useEffect, useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { DateFormat } from '../../../../../constants';
import { useGetLenderSubmission, useValidatedParams } from '../../../../../hooks';
import { KeyValue } from '../../../../common/KeyValue.component';
import { LayoutGrid } from '../../../../common/LayoutGrid/LayoutGrid';

interface SubmissionStatusProps {
  submissionId?: string;
  lenderName?: string;
}

export const SubmissionStatus = ({ submissionId, lenderName }: SubmissionStatusProps) => {
  const { application } = useValidatedParams('application');
  const [enabled, setEnabled] = useState(true);

  const { data: lenderSubmissionData } = useGetLenderSubmission(application, submissionId, enabled, {
    useErrorBoundary: true,
  });

  const submissionErrors = useMemo(() => {
    if (lenderSubmissionData?.submissionResponse?.errors) {
      return Object.values(lenderSubmissionData.submissionResponse.errors).map((error) =>
        error.map((message) => message)
      );
    }
    return [];
  }, [lenderSubmissionData]);

  const showLoadingScreen = useMemo(() => {
    return (
      lenderSubmissionData?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionDispatched ||
      !lenderSubmissionData
    );
  }, [lenderSubmissionData]);

  useEffect(() => {
    if (
      !!lenderSubmissionData &&
      lenderSubmissionData.status !== NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionDispatched
    ) {
      setEnabled(false);
    }
  }, [setEnabled, lenderSubmissionData]);

  return (
    <Stack flexGrow={1} spacing={2}>
      {showLoadingScreen && (
        <Stack spacing={2} alignItems="center" flexGrow={1} sx={{ backgroundColor: 'grey.50', p: 3 }}>
          <CircularProgress sx={{ mb: 3 }} />
          <Typography variant="body2">Submitting Application to {lenderName}</Typography>
          <Typography variant="small">
            Feel free to leave this page while this submission is processed in the background.
          </Typography>
        </Stack>
      )}

      {lenderSubmissionData?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful && (
        <Stack spacing={2}>
          <Alert severity={'success'} sx={{ width: '100%' }}>
            <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
              Application successfully submitted.
            </AlertTitle>
            <Typography>The application has successfully been submitted to the lender.</Typography>
          </Alert>
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 12, md: 6 }}>
            <Stack spacing={2} flexDirection={'row'} alignItems={'center'}>
              <Typography variant="body2">Submission Status:</Typography>
              <Chip size="small" variant={'success'} label={lenderSubmissionData?.statusLabel} />
            </Stack>

            {lenderSubmissionData?.lenderPortalLink && (
              <Link to={lenderSubmissionData?.lenderPortalLink} target="_blank">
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
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 3 }}>
            <KeyValue keyText={'Lender'} valueText={lenderSubmissionData?.lender.name} />
            <KeyValue keyText={'Lender Application ID'} valueText={lenderSubmissionData?.externalReference} />
            <KeyValue
              keyText={'Date Submitted'}
              valueText={
                lenderSubmissionData?.createdAt &&
                format(lenderSubmissionData?.createdAt, DateFormat.DAY_MONTH_YEAR_TIME)
              }
            />
          </LayoutGrid>
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
            <KeyValue
              keyText={'Submitted By'}
              valueText={
                lenderSubmissionData?.submittedBy
                  ? `${lenderSubmissionData?.submittedBy?.name} (${lenderSubmissionData?.submittedBy?.email})`
                  : '-'
              }
            />
            <KeyValue
              keyText={'Broker Credentials'}
              valueText={
                lenderSubmissionData?.owner
                  ? `${lenderSubmissionData?.owner?.name} (${lenderSubmissionData?.owner?.email})`
                  : '-'
              }
            />
          </LayoutGrid>
          {lenderSubmissionData?.systemSubmissionReference && (
            <Box p={2} bgcolor={'grey.50'} borderRadius={1}>
              <Typography variant="small" color="textSecondary">
                System submission reference {lenderSubmissionData?.systemSubmissionReference}
              </Typography>
            </Box>
          )}
        </Stack>
      )}

      {lenderSubmissionData?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionFailed && (
        <Stack spacing={2}>
          <Alert severity={'error'} sx={{ width: '100%' }}>
            <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
              There was an issue with the lender submission.
            </AlertTitle>
            <Typography>Please update the application and re-try the submission via API.</Typography>
          </Alert>
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 12, md: 6 }}>
            <Stack spacing={2} flexDirection={'row'} alignItems={'center'}>
              <Typography variant="body2">Submission Status:</Typography>
              <Chip size="small" variant={'error'} label={lenderSubmissionData?.statusLabel} />
            </Stack>
          </LayoutGrid>
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 3 }}>
            <KeyValue keyText={'Lender'} valueText={lenderSubmissionData?.lender.name} />
            <KeyValue keyText={'Lender Application ID'} valueText={lenderSubmissionData?.externalReference} />
            <KeyValue
              keyText={'Date Submitted'}
              valueText={
                lenderSubmissionData?.createdAt &&
                format(lenderSubmissionData?.createdAt, DateFormat.DAY_MONTH_YEAR_TIME)
              }
            />
          </LayoutGrid>
          <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
            <KeyValue
              keyText={'Submitted By'}
              valueText={
                lenderSubmissionData?.submittedBy
                  ? `${lenderSubmissionData?.submittedBy?.name} (${lenderSubmissionData?.submittedBy?.email})`
                  : '-'
              }
            />
            <KeyValue
              keyText={'Broker Credentials'}
              valueText={
                lenderSubmissionData?.owner
                  ? `${lenderSubmissionData?.owner?.name} (${lenderSubmissionData?.owner?.email})`
                  : '-'
              }
            />
          </LayoutGrid>
          {lenderSubmissionData?.systemSubmissionReference && (
            <Box p={2} bgcolor={'grey.50'} borderRadius={1}>
              <Typography variant="small" color="textSecondary">
                System submission reference {lenderSubmissionData?.systemSubmissionReference}
              </Typography>
            </Box>
          )}
          <Stack spacing={2}>
            <Typography variant="h6">Submission Response</Typography>
            {!isEmpty(submissionErrors) && (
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
            )}
            {isEmpty(submissionErrors) && lenderSubmissionData.failureReason && (
              <Stack spacing={1}>
                <Typography>{lenderSubmissionData.failureReason}</Typography>
                <Typography variant="small" color="error" sx={{ wordBreak: 'break-word', whiteSpace: 'pre' }}>
                  {lenderSubmissionData.humanReadableError || JSON.stringify(lenderSubmissionData.submissionResponse)}
                </Typography>
              </Stack>
            )}
            {isEmpty(submissionErrors) && !lenderSubmissionData.failureReason && (
              <Box p={2} bgcolor="grey.50" borderRadius={1}>
                <Typography variant="small" color="error" sx={{ wordBreak: 'break-word', whiteSpace: 'pre' }}>
                  {lenderSubmissionData.humanReadableError || JSON.stringify(lenderSubmissionData.submissionResponse)}
                </Typography>
              </Box>
            )}
          </Stack>
        </Stack>
      )}
    </Stack>
  );
};
