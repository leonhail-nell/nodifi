import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import { EquifaxEnumsStatus } from '@nodifi/types';
import {
  DateFormat,
  EQUIFAX_DEFAULT_ERROR_CODE,
  EquifaxReportError,
  EquifaxReportRunning,
  EquifaxTabs,
  FileNotAvailable,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleProps,
  PdfEmbed,
  useEquifaxGetBeneficialOwnership,
} from '@nodifi/ui';
import { formatAcn } from '@nodifi/utils';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const EquifaxCompanyFileCurrentReport = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isLoading } = useEquifaxGetBeneficialOwnership(params?.id);

  const pageActions = useMemo(
    () => [
      ...(reportData?.status === EquifaxEnumsStatus.Complete
        ? [
            {
              label: 'Download PDF',
              variant: 'light',
              icon: DownloadOutlined,
              href: reportData.links?.download,
              download: `equifax-beneficial-owner-report${format(new Date(), 'yyyyMMddss')}.pdf`,
            },
          ]
        : []),
    ],
    [reportData]
  );

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Equifax Reports"
          buttonProps={{
            onClick: () => navigate(paths.tools.equifax.href(), { state: { tab: EquifaxTabs.ReportHistory } }),
          }}
        />
        <PageTitle title={'Company File Current'} actions={pageActions as PageTitleProps['actions']} />
      </PageHeader>

      {(reportData?.status === EquifaxEnumsStatus.Running || reportData?.status === EquifaxEnumsStatus.Pending) && (
        <EquifaxReportRunning
          title={`Running Company File Current Search Search for ${formatAcn(reportData.formRequest.acn)}`}
        />
      )}

      {reportData?.status === EquifaxEnumsStatus.Complete && (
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

      {(reportData?.status === EquifaxEnumsStatus.Failed || isError) && (
        <EquifaxReportError
          title={reportData?.failure?.title}
          message={reportData?.failure?.message ?? ''}
          code={reportData?.failure?.code ?? EQUIFAX_DEFAULT_ERROR_CODE}
          buttonProps={{
            onClick: () => navigate(`./edit`),
          }}
        />
      )}
    </PageContainer>
  );
};

export default EquifaxCompanyFileCurrentReport;
