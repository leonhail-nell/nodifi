import { ContentLoader, PageContainer, PageContent, PdfEmbed } from '@/components';
import { DateFormat } from '@/constants';
import { useExportCreditPaper } from '@/hooks';
import { useIsMutating } from '@tanstack/react-query';
import { format } from 'date-fns';
import { ReactElement, useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';

export const CreditPaperExport = (): ReactElement => {
  const { application, creditPaper: creditPaperId } = useParams();
  const [url, setUrl] = useState<string>();
  const isMutating = useIsMutating();
  const { data: creditPaper, isFetching: creditPaperIsFetching } = useExportCreditPaper(application, creditPaperId, {
    useErrorBoundary: true,
  });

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
    <PageContainer sx={{ width: '100%', height: '100%' }} disableGutters={true}>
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
