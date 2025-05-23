import { Stack } from '@mui/material';
import { EquifaxEnumsReportType, EquifaxEnumsStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { EquifaxReportError, EquifaxReportRunning, FileNotAvailable, PdfEmbed } from '../../components';
import { DateFormat, EQUIFAX_DEFAULT_ERROR_CODE } from '../../constants';
import { EquifaxThemeProvider } from '../../themes';

interface EquifaxApplicationBusinessReportProps {
  businessReport: App.Equifax.Data.DTO.BusinessReportData;
}

export const EquifaxApplicationBusinessReport = ({ businessReport }: EquifaxApplicationBusinessReportProps) => {
  const { status, reportUri, reportType, organisationName, failedResponse } = businessReport;

  const isPending = useMemo(
    () => status === EquifaxEnumsStatus.Pending || status === EquifaxEnumsStatus.Running,
    [status]
  );

  const fileName = useMemo(() => {
    return reportType === EquifaxEnumsReportType.CompanyBeneficialOwnership
      ? `Equifax-CompanyFile-${organisationName}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`
      : `Equifax-BeneficialOwner-${organisationName}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`;
  }, [organisationName, reportType]);

  return (
    <Stack flexGrow={1}>
      <EquifaxThemeProvider>
        {isPending && <EquifaxReportRunning title={`Running Equifax ${reportType} Report for ${organisationName}`} />}
        {status === EquifaxEnumsStatus.Failed && (
          <EquifaxReportError
            title={failedResponse?.title || `Equifax ${reportType} Error`}
            message={failedResponse?.message || 'An error occurred while generating the report.'}
            code={failedResponse?.code || EQUIFAX_DEFAULT_ERROR_CODE}
            hideEditButton
          />
        )}
      </EquifaxThemeProvider>
      {status === EquifaxEnumsStatus.Complete &&
        (reportUri ? <PdfEmbed file={reportUri} filename={fileName} /> : <FileNotAvailable />)}
    </Stack>
  );
};
