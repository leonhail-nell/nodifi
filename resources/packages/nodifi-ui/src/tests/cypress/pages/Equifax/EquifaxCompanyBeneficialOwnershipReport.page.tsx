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
  PageLoader,
  PageTitle,
  PageTitleProps,
  PdfEmbed,
} from '../../../../components';
import { DateFormat, EQUIFAX_DEFAULT_ERROR_CODE, EquifaxTabs } from '../../../../constants';
import { useEquifaxGetBeneficialOwnership } from '../../../../hooks';
import { formatAcn } from '../../../../utils';

export const EquifaxCompanyBeneficialOwnershipReport = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isLoading } = useEquifaxGetBeneficialOwnership(params?.id);

  const pageActions = useMemo(() => {
    const actions: PageTitleProps['actions'] = [];

    if (reportData?.status === EquifaxEnumsStatus.Complete) {
      actions.push({
        label: 'Download PDF',
        variant: 'light',
        icon: DownloadOutlined,
        href: reportData.links?.download,
        download: `equifax-beneficial-owner-report${format(new Date(), 'yyyyMMddss')}.pdf`,
      });
    }
    return actions;
  }, [reportData]);

  if (isLoading) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Equifax Reports"
          buttonProps={{ onClick: () => navigate(`../../`, { state: { tab: EquifaxTabs.ReportHistory } }) }}
        />
        <PageTitle title={'Company Beneficial Ownership'} actions={pageActions} />
      </PageHeader>

      {(reportData?.status === EquifaxEnumsStatus.Running || reportData?.status === EquifaxEnumsStatus.Pending) && (
        <EquifaxReportRunning
          title={`Running Company Beneficial Ownership Search for ${formatAcn(reportData.formRequest.acn)}`}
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
