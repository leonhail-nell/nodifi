import { Stack } from '@mui/material';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { DateFormat, EQUIFAX_DEFAULT_ERROR_CODE } from '../../constants';
import { EquifaxPPSRSearchSchemaType } from '../../schemas';
import { EquifaxThemeProvider } from '../../themes';
import { EquifaxPPSRDetails } from './EquifaxPPSRDetails.component';
import { EquifaxPPSRSearch } from './EquifaxPPSRSearch.component';
import { EquifaxReportError } from './EquifaxReportError.component';
import { EquifaxReportRunning } from './EquifaxReportRunning.component';

interface EquifaxApplicationPPSRReportProps {
  ppsrReport?: App.Equifax.Data.Responses.PpsrEquifaxReportData;
  handleReportRun?: (values: EquifaxPPSRSearchSchemaType) => void;
  handleResetReportState: () => void;
  onChangeSearchTerm?: (value: string) => void;
}

export const EquifaxApplicationPPSRReport = ({
  ppsrReport,
  handleReportRun,
  handleResetReportState,
  onChangeSearchTerm,
}: EquifaxApplicationPPSRReportProps) => {
  const isPending = useMemo(
    () => ppsrReport?.status === EquifaxEnumsStatus.Pending || ppsrReport?.status === EquifaxEnumsStatus.Running,
    [ppsrReport?.status]
  );

  return (
    <Stack sx={{ containerType: 'inline-size' }} flexGrow={1}>
      <EquifaxThemeProvider>
        {!ppsrReport && <EquifaxPPSRSearch onClick={handleReportRun} onChangeSearchTerm={onChangeSearchTerm} />}
        {isPending && <EquifaxReportRunning title={'Running PPSR Search.'} />}
        {ppsrReport?.status === EquifaxEnumsStatus.Failed && (
          <EquifaxReportError
            title={ppsrReport?.failedResponse?.title || 'No Report Returned.'}
            message={ppsrReport?.failedResponse?.message || 'A file was not found for the details requested.'}
            code={ppsrReport?.failedResponse?.code || EQUIFAX_DEFAULT_ERROR_CODE}
            buttonProps={{
              onClick: handleResetReportState,
            }}
          />
        )}
      </EquifaxThemeProvider>
      {ppsrReport?.status === EquifaxEnumsStatus.Complete && (
        <EquifaxPPSRDetails
          breakPoints={{ xs: 12, sm: 6, xl: 3 }}
          equifaxId={ppsrReport.externalId}
          date={format(new Date(ppsrReport.createdAt), DateFormat.DAY_MONTH_YEAR_TIME)}
          user={ppsrReport.requestedBy}
          numberType={ppsrReport.numberType}
          searchTerm={ppsrReport.searchTerm}
          collateralClass={ppsrReport.collateralClass}
          registrations={ppsrReport.attachments}
        />
      )}
    </Stack>
  );
};
