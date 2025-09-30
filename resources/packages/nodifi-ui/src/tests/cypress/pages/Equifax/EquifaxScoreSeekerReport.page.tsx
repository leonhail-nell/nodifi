import { useNavigate, useParams } from 'react-router-dom';
import {
  EquifaxScoreSeekerReportContent,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
} from '../../../../components';
import { EquifaxTabs } from '../../../../constants';
import { useEquifaxGetScoreSeekerReport } from '../../../../hooks';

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
      {!isFetching && <EquifaxScoreSeekerReportContent reportData={reportData} isError={isError} />}
    </PageContainer>
  );
};
