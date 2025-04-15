import { EquifaxEnumsStatus } from '@nodifi/types';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EquifaxReportError,
  EquifaxReportRunning,
  EquifaxScoreSeekerDetails,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';
import { EQUIFAX_DEFAULT_ERROR_CODE, EquifaxTabs } from '../../constants';
import { useEquifaxGetScoreSeekerReport } from '../../hooks';

export const EquifaxScoreSeekerReportPage = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetScoreSeekerReport(params?.id);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Equifax Reports"
          buttonProps={{ onClick: () => navigate(`../../`, { state: { tab: EquifaxTabs.ReportHistory } }) }}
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
              buttonProps={{ onClick: () => navigate(`./edit`) }}
            />
          )}
        </>
      )}
    </PageContainer>
  );
};
