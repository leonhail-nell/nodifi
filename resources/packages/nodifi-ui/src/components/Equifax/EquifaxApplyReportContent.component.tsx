import { EquifaxEnumsStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { useNavigate } from 'react-router-dom';
import { DateFormat, EQUIFAX_DEFAULT_ERROR_CODE } from '../../constants';
import { ApplyReportResponse } from '../../hooks/Equifax/useEquifaxGetApplyReport';
import { FileNotAvailable } from '../common/FileNotAvailable.component';
import { PageContent } from '../common/Page/PageContent.component';
import { PdfEmbed } from '../common/PdfEmbed.component';
import { EquifaxReportError } from './EquifaxReportError.component';
import { EquifaxReportRunning } from './EquifaxReportRunning.component';

export const EquifaxApplyReportContent = ({
  reportData,
  isError = false,
}: {
  reportData: ApplyReportResponse;
  isError?: boolean;
}) => {
  const navigate = useNavigate();

  return (
    <>
      {(reportData.status === EquifaxEnumsStatus.Running || reportData.status === EquifaxEnumsStatus.Pending) && (
        <EquifaxReportRunning title={`Retrieving Equifax Apply Report for ${reportData.fullName}`} />
      )}
      {reportData.status === EquifaxEnumsStatus.Complete && (
        <PageContent height={'100%'}>
          {reportData.links?.pdf ? (
            <PdfEmbed
              file={reportData.links.pdf}
              filename={`equifax-apply-report${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`}
            />
          ) : (
            <FileNotAvailable />
          )}
        </PageContent>
      )}
      {(reportData.status === EquifaxEnumsStatus.Failed || isError) && (
        <EquifaxReportError
          title={reportData?.failure?.title}
          message={reportData?.failure?.message ?? ''}
          code={reportData?.failure?.code ?? EQUIFAX_DEFAULT_ERROR_CODE}
          equifaxId={reportData?.equifaxId ?? ''}
          buttonProps={{ onClick: () => navigate(`./edit`) }}
        />
      )}
    </>
  );
};
