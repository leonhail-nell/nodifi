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
import { useCurrentUser, useEquifaxGetScoreSeekerReport } from '@/hooks';
import { EquifaxEnumsStatus } from '@/types/enums';
import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const EquifaxScoreSeekerReportPage = () => {
  const [statusRunning, setStatusRunning] = useState(true);
  const params = useParams();
  const navigate = useNavigate();
  const { data: currentUser } = useCurrentUser();
  const { data: reportData } = useEquifaxGetScoreSeekerReport(params?.id, statusRunning);

  useEffect(() => {
    if (reportData?.status === EquifaxEnumsStatus.Complete || reportData?.status === EquifaxEnumsStatus.Failed) {
      setStatusRunning(false);
    }
  }, [reportData?.status, setStatusRunning]);

  return (
    <PageContainer sx={{ height: 'calc(100vh - 250px)' }}>
      <PageHeader>
        <NavigationBack label="Equifax Reports" buttonProps={{ onClick: () => navigate(`/equifax`) }} />
        <PageTitle title={'Score Seeker Report'} />
      </PageHeader>
      {reportData?.status === EquifaxEnumsStatus.Running && <EquifaxReportRunning name={currentUser?.user.name} />}
      {reportData?.status === EquifaxEnumsStatus.Complete && (
        <PageContent>
          <EquifaxScoreSeekerDetails data={reportData.response} />
        </PageContent>
      )}
      {reportData?.status === EquifaxEnumsStatus.Failed && <EquifaxReportError data={reportData.response} />}
    </PageContainer>
  );
};
