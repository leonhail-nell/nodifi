import { EquifaxEnumsStatus } from '@nodifi/types';
import { useNavigate } from 'react-router-dom';
import { EQUIFAX_DEFAULT_ERROR_CODE } from '../../constants';
import { ScoreSeekerReportResponse } from '../../hooks/Equifax/useEquifaxGetScoreSeekerReport';
import { PageContent } from '../common/Page/PageContent.component';
import { EquifaxReportError } from './EquifaxReportError.component';
import { EquifaxReportRunning } from './EquifaxReportRunning.component';
import { EquifaxScoreSeekerDetails } from './EquifaxScoreSeekerDetails.component';

export const EquifaxScoreSeekerReportContent = ({
  reportData,
  isError = false,
}: {
  reportData?: ScoreSeekerReportResponse;
  isError?: boolean;
}) => {
  const navigate = useNavigate();

  return (
    <>
      {(reportData?.status === EquifaxEnumsStatus.Running || reportData?.status === EquifaxEnumsStatus.Pending) && (
        <EquifaxReportRunning title={`Retrieving Equifax Score Seeker Report for  ${reportData.fullName}`} />
      )}
      {reportData?.status === EquifaxEnumsStatus.Complete && (
        <PageContent>
          <EquifaxScoreSeekerDetails data={reportData.success} />
        </PageContent>
      )}
      {(reportData?.status === EquifaxEnumsStatus.Failed || isError) && (
        <EquifaxReportError
          title={reportData?.failure?.title}
          message={reportData?.failure?.message ?? ''}
          code={reportData?.failure?.code ?? EQUIFAX_DEFAULT_ERROR_CODE}
          buttonProps={{ onClick: () => navigate(`./edit`) }}
        />
      )}
    </>
  );
};
