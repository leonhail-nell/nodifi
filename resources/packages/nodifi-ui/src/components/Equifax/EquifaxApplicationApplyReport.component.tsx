import { Stack } from '@mui/material';
import { EquifaxEnumsFormRequestReportMethod, EquifaxEnumsStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { EquifaxReportError, EquifaxReportRunning, PdfEmbed } from '../../components';
import { DateFormat, EQUIFAX_DEFAULT_ERROR_CODE } from '../../constants';
import { EquifaxThemeProvider } from '../../themes';

interface EquifaxApplicationApplyReportProps {
  applyReport: App.Equifax.Data.Responses.ApplyEquifaxReportData;
}

export const EquifaxApplicationApplyReport = ({ applyReport }: EquifaxApplicationApplyReportProps) => {
  const { status, reportUri, reportType, individualData, failedResponse, reportMethod } = applyReport;

  const isPending = useMemo(
    () => status === EquifaxEnumsStatus.Pending || status === EquifaxEnumsStatus.Running,
    [status]
  );

  const isPersonalDetails = useMemo(
    () => reportMethod === EquifaxEnumsFormRequestReportMethod.PersonalDetails,
    [reportMethod]
  );

  return (
    <Stack flexGrow={1}>
      <EquifaxThemeProvider>
        {isPending && (
          <EquifaxReportRunning
            title={
              isPersonalDetails
                ? `Running Equifax ${reportType} Report for ${individualData?.fullName}`
                : `Running Equifax ${reportType} Report`
            }
          />
        )}
        {status === EquifaxEnumsStatus.Failed && (
          <EquifaxReportError
            title={failedResponse?.title || `Equifax ${reportType} Error`}
            message={failedResponse?.message || 'An error occurred while generating the report.'}
            code={failedResponse?.code || EQUIFAX_DEFAULT_ERROR_CODE}
            hideEditButton
          />
        )}
      </EquifaxThemeProvider>
      {status === EquifaxEnumsStatus.Complete && (
        <PdfEmbed
          file={reportUri ?? ''}
          filename={`equifax-apply-report${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`}
        />
      )}
    </Stack>
  );
};
