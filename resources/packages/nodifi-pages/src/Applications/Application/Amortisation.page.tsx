import { Alert, Typography } from '@mui/material';
import {
  AmortisationCalculatorRepaymentSchedule,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SplitButton,
  useDownloadAmortisationCalculator,
  useDownloadRepaymentSchedule,
  useGetLoanSpecificDetails,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router';

const Amortisation = () => {
  const { application } = useParams();
  const { data, isLoading } = useGetLoanSpecificDetails(application, { throwOnError: true });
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
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          variant={'flexible'}
          title={'Amortisation'}
          endAdornment={
            data?.isAmortisationSuccessful && (
              <>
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
              </>
            )
          }
        />
      </PageHeader>
      <PageContent>
        {!isLoading && !data?.isAmortisationSuccessful && (
          <Alert severity="error">
            <Typography>
              An amortisation schedule was not able to be calculated for this application. Please check the
              application&apos;s loan details and try again.
            </Typography>
          </Alert>
        )}

        <AmortisationCalculatorRepaymentSchedule results={data?.amortisationOutput ?? undefined} />
      </PageContent>
    </PageContainer>
  );
};

export const Component = Amortisation;
export default Amortisation;
