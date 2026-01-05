import DownloadOutlined from '@mui/icons-material/DownloadOutlined';
import { Box } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ActionButtons,
  DateFormat,
  NavigationBack,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  PdfEmbed,
  useCreditPaper,
} from '@nodifi/ui';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { useParams } from 'react-router';

const CreditPaperViewExisting = () => {
  const { application, creditPaper: creditPaperId } = useParams();
  const creditPaper = useCreditPaper(application, creditPaperId, { throwOnError: true });

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Download PDF',
        onClick: () => {
          const link = document.createElement('a');
          link.href = creditPaper.data?.reportUri || '';
          link.download = `credit-paper-${format(new Date(), 'yyyyMMddss')}.pdf`;
          link.click();
        },
        startIcon: DownloadOutlined,
        variant: 'light',
      },
    ];
  }, [creditPaper.data?.reportUri]);

  return (
    <Box height={'100%'} width={'100%'}>
      <PageHeader paddingLeft={3} paddingRight={3}>
        <NavigationBack label="Papers" to={paths.applications.application.commercial.creditPapers.href(application)} />

        <PageTitle title={'Credit Paper'} endAdornment={<PageTitleActionButtons actions={pageActions} />} />
      </PageHeader>

      <PdfEmbed
        file={creditPaper.data?.reportUri || ''}
        filename={`credit-paper-${creditPaperId}-${format(new Date(), DateFormat.YEAR_MONTH_DAY_SECOND)}.pdf`}
      />
    </Box>
  );
};

export default CreditPaperViewExisting;
