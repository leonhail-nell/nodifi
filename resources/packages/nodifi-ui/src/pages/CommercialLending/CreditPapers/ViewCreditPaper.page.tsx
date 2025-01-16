import { NavigationBack, PageHeader, PageTitle, PageTitleProps, PdfEmbed } from '@/components';
import { useCreditPaper } from '@/hooks';
import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { Box } from '@mui/material';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const ViewCreditPaper = () => {
  const navigate = useNavigate();
  const { application, creditPaper: creditPaperId } = useParams();
  const creditPaper = useCreditPaper(application, creditPaperId, { useErrorBoundary: true });

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Download PDF',
        onClick: () => {
          const link = document.createElement('a');
          link.href = creditPaper.data?.reportUrl || '';
          link.download = `credit-paper-${format(new Date(), 'yyyyMMddss')}.pdf`;
          link.click();
        },
        icon: DownloadOutlined,
        variant: 'light',
      },
    ];
  }, [creditPaper.data?.reportUrl]);

  return (
    <Box height={'100%'}>
      <PageHeader paddingLeft={3} paddingRight={3}>
        <NavigationBack label="Papers" buttonProps={{ onClick: () => navigate('../') }} />

        <PageTitle title={creditPaper.data?.documentSetup.documentName ?? 'Credit Paper'} actions={pageActions} />
      </PageHeader>

      <PdfEmbed file={creditPaper.data?.reportUrl || ''} />
    </Box>
  );
};
