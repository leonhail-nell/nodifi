import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { EquifaxEnumsStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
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
} from '../../components';
import { DateFormat, EQUIFAX_DEFAULT_ERROR_CODE, EquifaxTabs } from '../../constants';
import { useEquifaxGetApplyReport } from '../../hooks';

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
          buttonProps={{ onClick: () => navigate(`../../`, { state: { tab: EquifaxTabs.ReportHistory } }) }}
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
              {reportData.links?.pdf ? (
                <PdfEmbed
                  file={reportData.links.pdf}
                  filename={`equifax-apply-report${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`}
                />
              ) : (
                <FileNotAvailable />
              )}
            </PageContent>
          )}
          {(reportData.status === EquifaxEnumsStatus.Failed || isError) && (
            <EquifaxReportError
              title={reportData?.failure?.title}
              message={reportData?.failure?.message ?? ''}
              code={reportData?.failure?.code ?? EQUIFAX_DEFAULT_ERROR_CODE}
              equifaxId={reportData?.equifaxId ?? ''}
              buttonProps={{ onClick: () => navigate(`./edit`) }}
            />
          )}
        </>
      )}
    </PageContainer>
  );
};
