import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import OpenInNewIcon from '@mui/icons-material/OpenInNew';
import {
  Accordion,
  AccordionDetails,
  AccordionSummary,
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
import { ReactElement, useCallback, useEffect, useMemo, useState } from 'react';
import { Link, useNavigate, useParams } from 'react-router-dom';
import {
  KeyValue,
  LayoutGrid,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '../../components';
import { DateFormat } from '../../constants';
import { useGetLenderSubmission } from '../../hooks';

export const SubmitViaApiResult = (): ReactElement => {
  const { application, submission } = useParams();
  const [getLenderSubmissionEnabled, setGetLenderSubmissionEnabled] = useState(true);
  const { data: lenderSubmission, isLoading } = useGetLenderSubmission(
    application,
    submission,
    getLenderSubmissionEnabled
  );
  const navigate = useNavigate();

  const submissionErrors = useMemo(() => {
    if (lenderSubmission?.submissionResponse?.errors) {
      return Object.values(lenderSubmission.submissionResponse.errors).map((error) => error.map((message) => message));
    }
    return [];
  }, [lenderSubmission]);

  const gotoApplicationSummary = useCallback(() => {
    navigate(`/v2/applications/${application}/api-submissions`);
  }, [navigate, application]);

  useEffect(() => {
    const redirectTimer = setTimeout(() => {
      if (lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionDispatched) {
        gotoApplicationSummary();
      }
    }, 60000);

    return () => clearTimeout(redirectTimer);
  }, [gotoApplicationSummary, lenderSubmission?.status]);

  useEffect(() => {
    if (
      lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionFailed ||
      lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful
    ) {
      setGetLenderSubmissionEnabled(false);
    }
  }, [lenderSubmission?.status, setGetLenderSubmissionEnabled]);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NavigationBack label="Application Summary" buttonProps={{ onClick: gotoApplicationSummary }} />
        <PageTitle title={'Submit to Lender via API'} />
      </PageHeader>
      <PageContent height={'100%'}>
        {lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionDispatched ? (
          <Stack spacing={2} justifyContent="center" alignItems="center" flexGrow={1} alignSelf="center">
            <CircularProgress sx={{ mb: 3 }} />
            <Typography variant="body2">Submitting Application to {lenderSubmission?.lender.name}</Typography>
            <Typography variant="small">
              Feel free to leave this page while this submission is processed in the background.
            </Typography>
          </Stack>
        ) : (
          <Stack spacing={2}>
            <Alert
              severity={
                lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful
                  ? 'success'
                  : 'error'
              }
              sx={{ width: '100%' }}
            >
              <AlertTitle sx={{ fontSize: 16 }} color={'inherit'}>
                {lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful
                  ? 'Application successfully submitted.'
                  : 'There was an issue with the lender submission.'}
              </AlertTitle>
              <Typography>
                {lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful
                  ? 'The application has successfully been submitted to the lender.'
                  : 'Please update the application and re-try the submission via API.'}
              </Typography>
            </Alert>
            <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 12, md: 6 }}>
              <Stack spacing={2} flexDirection={'row'} alignItems={'center'}>
                <Typography variant="body2">Submission Status:</Typography>
                <Chip
                  size="small"
                  variant={
                    lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful
                      ? 'success'
                      : lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionFailed
                        ? 'error'
                        : 'info'
                  }
                  label={lenderSubmission?.statusLabel}
                />
              </Stack>
              {lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionSuccessful &&
                lenderSubmission?.lenderPortalLink && (
                  <Link to={lenderSubmission?.lenderPortalLink} target="_blank">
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
              <KeyValue keyText={'Lender'} valueText={lenderSubmission?.lender.name} />
              <KeyValue keyText={'Lender Application ID'} valueText={lenderSubmission?.externalReference} />
              <KeyValue
                keyText={'Date Submitted'}
                valueText={
                  lenderSubmission?.createdAt && format(lenderSubmission?.createdAt, DateFormat.DAY_MONTH_YEAR_TIME)
                }
              />
            </LayoutGrid>
            <LayoutGrid container columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
              <KeyValue
                keyText={'Submitted By'}
                valueText={
                  lenderSubmission?.submittedBy
                    ? `${lenderSubmission?.submittedBy?.name} (${lenderSubmission?.submittedBy?.email})`
                    : '-'
                }
              />
              <KeyValue
                keyText={'Broker Credentials'}
                valueText={
                  lenderSubmission?.owner ? `${lenderSubmission?.owner?.name} (${lenderSubmission?.owner?.email})` : '-'
                }
              />
            </LayoutGrid>

            {lenderSubmission?.systemSubmissionReference && (
              <Box p={2} bgcolor={'grey.50'} borderRadius={1}>
                <Typography variant="small" color="textSecondary">
                  System submission reference {lenderSubmission?.systemSubmissionReference}
                </Typography>
              </Box>
            )}

            {lenderSubmission?.status === NodifiEnumValuesLenderSubmissionStatus.LenderSubmissionFailed && (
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
                ) : lenderSubmission.failureReason ? (
                  <Accordion>
                    <AccordionSummary expandIcon={<ExpandMoreIcon />}>
                      {lenderSubmission.failureReason}
                    </AccordionSummary>
                    <AccordionDetails>
                      <Box p={2} bgcolor={'grey.50'} borderRadius={1}>
                        <Typography variant="small" color="error" sx={{ wordBreak: 'break-word' }}>
                          {JSON.stringify(lenderSubmission?.submissionResponse)}
                        </Typography>
                      </Box>
                    </AccordionDetails>
                  </Accordion>
                ) : (
                  <Box p={2} bgcolor={'grey.50'} borderRadius={1}>
                    <Typography variant="small" color="error" sx={{ wordBreak: 'break-word' }}>
                      {JSON.stringify(lenderSubmission?.submissionResponse)}
                    </Typography>
                  </Box>
                )}
              </Stack>
            )}
          </Stack>
        )}
      </PageContent>
    </PageContainer>
  );
};
