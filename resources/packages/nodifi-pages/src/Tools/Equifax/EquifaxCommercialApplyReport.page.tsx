import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  EquifaxCommercialApplyReportContent,
  EquifaxTabs,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  PageTitleProps,
  useEquifaxGetApplyReport,
} from '@nodifi/ui';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const EquifaxCommercialApplyReport = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetApplyReport(params?.id);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return reportData?.links?.pdf
      ? [
          {
            label: 'Download PDF',
            href: reportData?.links?.pdf,
            download: `equifax-commercial-apply-report${format(new Date(), 'yyyyMMddss')}.pdf`,
            icon: DownloadOutlined,
            variant: 'contained',
          },
        ]
      : [];
  }, [reportData]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Equifax Reports"
          buttonProps={{
            onClick: () => navigate(paths.tools.equifax.href(), { state: { tab: EquifaxTabs.ReportHistory } }),
          }}
        />
        <PageTitle title={'Equifax Commercial Apply Report'} actions={pageActions} />
      </PageHeader>
      {!isFetching && !!reportData && <EquifaxCommercialApplyReportContent reportData={reportData} isError={isError} />}
    </PageContainer>
  );
};

export default EquifaxCommercialApplyReport;
