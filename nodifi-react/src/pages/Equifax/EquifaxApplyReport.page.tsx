import {
  EquifaxReportError,
  EquifaxReportRunning,
  FileNotAvailable,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PdfEmbed,
} from '@/components';
import { EQUIFAX_DEFAULT_ERROR_CODE, EquifaxReportTypeRouteMap, EquifaxTabs } from '@/constants';
import { useEquifaxGetApplyReport } from '@/hooks';
import { EquifaxEnumsStatus, TypeOfEquifaxEnumsReportType } from '@/types/enums';
import { DownloadOutlined } from '@mui/icons-material';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const EquifaxApplyReportPage = () => {
  const [statusRunning, setStatusRunning] = useState(true);
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetApplyReport(params?.id, statusRunning);

  const handleEdit = useCallback(
    (reportType: TypeOfEquifaxEnumsReportType) => {
      navigate(`/equifax/${EquifaxReportTypeRouteMap[reportType]}/${params.id}/edit`);
    },
    [navigate, params?.id]
  );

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
        <PageTitle title={'Equifax Apply Report'} actions={pageActions} />
      </PageHeader>
      {!isFetching && !!reportData && (
        <>
          {(reportData.status === EquifaxEnumsStatus.Running || reportData.status === EquifaxEnumsStatus.Pending) && (
            <EquifaxReportRunning title={`Retrieving Equifax Apply Report for ${reportData.fullName}`} />
          )}
          {reportData.status === EquifaxEnumsStatus.Complete && (
            <PageContent height={'100%'}>
              {reportData.links?.pdf ? <PdfEmbed file={reportData.links.pdf} /> : <FileNotAvailable />}
            </PageContent>
          )}
          {(reportData.status === EquifaxEnumsStatus.Failed || isError) && (
            <EquifaxReportError
              title={reportData?.failure?.title}
              message={reportData?.failure?.message ?? ''}
              code={reportData?.failure?.code ?? EQUIFAX_DEFAULT_ERROR_CODE}
              equifaxId={reportData?.equifaxId ?? ''}
              buttonProps={{ onClick: () => handleEdit(reportData?.reportType) }}
            />
          )}
        </>
      )}
    </PageContainer>
  );
};
