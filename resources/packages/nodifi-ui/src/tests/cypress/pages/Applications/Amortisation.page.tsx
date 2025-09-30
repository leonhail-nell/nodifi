import { Alert, Box, Typography } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';
import {
  AmortisationCalculatorRepaymentSchedule,
  PageContainer,
  PageContent,
  SplitButton,
} from '../../../../components';
import {
  useDownloadAmortisationCalculator,
  useDownloadRepaymentSchedule,
  useGetLoanSpecificDetails,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';

export const Amortisation = () => {
  const { application } = useParams();
  const { data, isLoading } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });
  const { mutate: downloadCsv } = useDownloadAmortisationCalculator();
  const { mutate: downloadPdf } = useDownloadRepaymentSchedule();
  const { addNotification } = useNotifications();
  const [splitLoader, setSplitLoader] = useState(false);

  const handleExportCsv = useCallback(async () => {
    if (!application) {
      return addNotification({ title: 'Application ID is required', severity: 'error' });
    }

    setSplitLoader(true);

    downloadCsv(
      { application },
      {
        onSettled: () => setSplitLoader(false),
        onError: () => addNotification({ title: 'Failed to download CSV', severity: 'error' }),
      }
    );
  }, [addNotification, application, downloadCsv, setSplitLoader]);

  const handleExportPdf = useCallback(async () => {
    if (!application) {
      return addNotification({ title: 'Application ID is required', severity: 'error' });
    }

    setSplitLoader(true);

    downloadPdf(
      { application },
      {
        onSettled: () => setSplitLoader(false),
        onError: () => addNotification({ title: 'Failed to download PDF', severity: 'error' }),
      }
    );
  }, [addNotification, application, downloadPdf, setSplitLoader]);

  const exportSubActions = useMemo(
    () => [
      {
        title: 'Export PDF',
        onClick: handleExportPdf,
      },
    ],
    [handleExportPdf]
  );

  return (
    <PageContainer sx={{ my: 2 }}>
      <PageContent>
        {!isLoading && !data?.isAmortisationSuccessful && (
          <Alert severity="error">
            <Typography>
              An amortisation schedule was not able to be calculated for this application. Please check the
              application's loan details and try again.
            </Typography>
          </Alert>
        )}

        {data?.isAmortisationSuccessful && (
          <>
            <Box display="flex" justifyContent="end" bgcolor={(theme) => theme.palette.grey[50]} padding={2} mb={2}>
              <SplitButton
                variant={'contained'}
                buttonText={'Export CSV'}
                buttonProps={{
                  onClick: handleExportCsv,
                  loading: splitLoader,
                }}
                actions={exportSubActions}
                sx={{ alignSelf: 'start' }}
              />
            </Box>
            <AmortisationCalculatorRepaymentSchedule results={data?.amortisationOutput ?? undefined} />
          </>
        )}
      </PageContent>
    </PageContainer>
  );
};
export default Amortisation;
