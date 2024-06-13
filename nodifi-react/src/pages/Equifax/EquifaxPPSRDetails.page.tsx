import {
  EquifaxPPSRDetails,
  EquifaxReportError,
  EquifaxReportRunning,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { EQUIFAX_DEFAULT_ERROR_CODE, EquifaxTabs } from '@/constants';
import { useEquifaxGetPPSRDetails } from '@/hooks';
import { EquifaxEnumsStatus } from '@/types/enums';
import { useNavigate, useParams } from 'react-router-dom';

export const EquifaxPPSRDetailsPage = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetPPSRDetails(params?.id);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Equifax Reports"
          buttonProps={{ onClick: () => navigate(`../../`, { state: { tab: EquifaxTabs.ReportHistory } }) }}
        />
        <PageTitle title={'PPSR Search'} />
      </PageHeader>
      {!isFetching && (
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
                attachments={reportData.success.ppsrAttachments}
                restrictionDetail={reportData.success.restrictionDetail}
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
      )}
    </PageContainer>
  );
};
