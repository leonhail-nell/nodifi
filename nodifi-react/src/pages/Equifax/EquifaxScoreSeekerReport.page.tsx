import {
  EquifaxReportError,
  EquifaxReportRunning,
  EquifaxScoreSeekerDetails,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { EQUIFAX_DEFAULT_ERROR_CODE, EquifaxTabs } from '@/constants';
import { useEquifaxGetScoreSeekerReport } from '@/hooks';
import { EquifaxEnumsStatus } from '@/types/enums';
import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const EquifaxScoreSeekerReportPage = () => {
  const [statusRunning, setStatusRunning] = useState(true);
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetScoreSeekerReport(params?.id, statusRunning);

  useEffect(() => {
    if (
      reportData?.status === EquifaxEnumsStatus.Complete ||
      reportData?.status === EquifaxEnumsStatus.Failed ||
      isError
    ) {
      setStatusRunning(false);
    }
  }, [reportData, setStatusRunning, isError]);

  return (
    <PageContainer sx={{ height: 'calc(100vh - 250px)' }} size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Equifax Reports"
          buttonProps={{ onClick: () => navigate(`/equifax`, { state: { tab: EquifaxTabs.ReportHistory } }) }}
        />
        <PageTitle title={'Score Seeker Report'} />
      </PageHeader>
      {!isFetching && (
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
              equifaxId={reportData?.equifaxId ?? ''}
              buttonProps={{ onClick: () => navigate(`/equifax/score-seeker`) }}
            />
          )}
        </>
      )}
    </PageContainer>
  );
};
