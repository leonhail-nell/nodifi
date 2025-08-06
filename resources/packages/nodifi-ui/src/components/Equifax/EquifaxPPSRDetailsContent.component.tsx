import { EquifaxEnumsStatus } from '@nodifi/types';
import { useNavigate } from 'react-router-dom';
import { EQUIFAX_DEFAULT_ERROR_CODE } from '../../constants';
import { PPSRDetailsResponse } from '../../hooks/Equifax/useEquifaxGetPPSRDetails';
import { PageContent } from '../common/Page/PageContent.component';
import { EquifaxPPSRDetails } from './EquifaxPPSRDetails.component';
import { EquifaxReportError } from './EquifaxReportError.component';
import { EquifaxReportRunning } from './EquifaxReportRunning.component';

export const EquifaxPPSRDetailsContent = ({
  reportData,
  isError = false,
}: {
  reportData?: PPSRDetailsResponse;
  isError?: boolean;
}) => {
  const navigate = useNavigate();
  return (
    <>
      {(reportData?.status === EquifaxEnumsStatus.Running || reportData?.status === EquifaxEnumsStatus.Pending) && (
        <EquifaxReportRunning title={`Running PPSR Search.`} />
      )}
      {reportData?.status === EquifaxEnumsStatus.Complete && (
        <PageContent>
          <EquifaxPPSRDetails
            equifaxId={reportData.equifaxId}
            date={reportData.createdAt}
            user={reportData.fullName}
            numberType={reportData.formRequest.numberType}
            searchTerm={reportData.formRequest.searchTerm}
            collateralClass={reportData.formRequest.collateralClass}
            validateVIN={reportData.formRequest.validateVIN}
            registrations={reportData.success.ppsrAttachments}
          />
        </PageContent>
      )}
      {(reportData?.status === EquifaxEnumsStatus.Failed || isError) && (
        <EquifaxReportError
          title={reportData?.failure?.title}
          message={reportData?.failure?.message ?? ''}
          code={reportData?.failure?.code ?? EQUIFAX_DEFAULT_ERROR_CODE}
          buttonProps={{
            onClick: () => navigate(`./edit`),
          }}
        />
      )}
    </>
  );
};
