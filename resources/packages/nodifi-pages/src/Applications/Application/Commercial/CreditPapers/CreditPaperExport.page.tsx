import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ContentLoader,
  DateFormat,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  PdfEmbed,
  useCreditPaper,
  useExportCreditPaper,
} from '@nodifi/ui';
import { useIsMutating } from '@tanstack/react-query';
import { format } from 'date-fns';
import { ReactElement, useEffect, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';

const CreditPaperExport = (): ReactElement => {
  const { application, creditPaper: creditPaperId } = useParams();
  const [url, setUrl] = useState<string>();
  const isMutating = useIsMutating();
  const { data: creditPaperData, isLoading: creditPaperDataIsLoading } = useCreditPaper(application, creditPaperId, {
    useErrorBoundary: true,
  });
  const { data: creditPaper, isFetching: creditPaperIsFetching } = useExportCreditPaper(application, creditPaperId, {
    useErrorBoundary: true,
  });

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    if (!creditPaper || creditPaperDataIsLoading) return;

    return [
      {
        label: 'Download PDF',
        onClick: () => {
          const link = document.createElement('a');
          link.href = URL.createObjectURL(creditPaper);
          link.download = `credit-paper-${creditPaperId}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`;
          link.click();
        },
        icon: DownloadOutlined,
        variant: 'light',
      },
    ];
  }, [creditPaper, creditPaperId, creditPaperDataIsLoading]);

  useEffect(() => {
    if (creditPaper) {
      const objectUrl = URL.createObjectURL(creditPaper);

      setUrl(objectUrl);

      return () => URL.revokeObjectURL(objectUrl);
    }
  }, [creditPaper]);

  if (creditPaperIsFetching || !url || !!isMutating) {
    return <ContentLoader isLoading />;
  }

  return (
    <PageContainer sx={{ width: '100%', height: '100%' }} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          to={paths.applications.application.commercial.creditPapers.creditPaper.edit.href(application, creditPaperId)}
          label="Content"
        />
        <PageTitle title={creditPaperData?.name || 'Credit Paper'} {...(pageActions && { actions: pageActions })} />
      </PageHeader>

      <PageContent height={'100%'} paddingBottom={0}>
        <PdfEmbed
          key={url}
          file={url}
          filename={`credit-paper-${creditPaperId}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`}
        />
      </PageContent>
    </PageContainer>
  );
};

export default CreditPaperExport;
