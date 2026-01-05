import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  ActionButtons,
  EquifaxCommercialApplyReportContent,
  EquifaxTabs,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  useEquifaxGetApplyReport,
} from '@nodifi/ui';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';

const EquifaxCommercialApplyReport = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetApplyReport(params?.id);

  const pageActions = useMemo(() => {
    const actions: ActionButtons[] = [];

    if (reportData?.links?.pdf) {
      actions.push({
        label: 'Download PDF',
        href: reportData?.links?.pdf,
        download: `equifax-commercial-apply-report${format(new Date(), 'yyyyMMddss')}.pdf`,
        startIcon: DownloadOutlined,
        variant: 'contained',
      });
    }

    return actions;
  }, [reportData]);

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
          title={'Equifax Commercial Apply Report'}
          endAdornment={<PageTitleActionButtons actions={pageActions} />}
        />
      </PageHeader>
      {!isFetching && !!reportData && <EquifaxCommercialApplyReportContent reportData={reportData} isError={isError} />}
    </PageContainer>
  );
};

export default EquifaxCommercialApplyReport;
