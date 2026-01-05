import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  EquifaxScoreSeekerReportContent,
  EquifaxTabs,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  useEquifaxGetScoreSeekerReport,
} from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router';

const EquifaxScoreSeekerReport = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetScoreSeekerReport(params?.id);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label="Equifax Reports"
              buttonProps={{
                onClick: () => navigate(paths.tools.equifax.href(), { state: { tab: EquifaxTabs.ReportHistory } }),
              }}
            />
          }
          title={'Score Seeker Report'}
        />
      </PageHeader>
      {!isFetching && <EquifaxScoreSeekerReportContent reportData={reportData} isError={isError} />}
    </PageContainer>
  );
};

export default EquifaxScoreSeekerReport;
