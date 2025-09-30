import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  EquifaxApplyReportContent,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '../../../../components';
import { EquifaxTabs } from '../../../../constants';
import { useEquifaxGetApplyReport } from '../../../../hooks';

export const EquifaxApplyReportPage = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetApplyReport(params?.id);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return reportData?.links?.pdf
      ? [
          {
            label: 'Download PDF',
            href: reportData?.links?.pdf,
            download: `equifax-apply-report${format(new Date(), 'yyyyMMddss')}.pdf`,
            icon: DownloadOutlined,
            variant: 'contained',
          },
        ]
      : [];
  }, [reportData]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Equifax Reports"
          buttonProps={{ onClick: () => navigate(`../../../../`, { state: { tab: EquifaxTabs.ReportHistory } }) }}
        />
        <PageTitle title={'Equifax Apply Report'} actions={pageActions} />
      </PageHeader>
      {!isFetching && !!reportData && <EquifaxApplyReportContent reportData={reportData} isError={isError} />}
    </PageContainer>
  );
};
