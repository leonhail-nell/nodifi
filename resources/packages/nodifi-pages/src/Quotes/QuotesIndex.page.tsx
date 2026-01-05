import Add from '@mui/icons-material/Add';
import { quotes as paths } from '@nodifi/paths/shared/quotes.paths';
import {
  ActionButtons,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleActionButtons,
  QuotesContent,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate } from 'react-router';

const QuotesIndex = () => {
  const navigate = useNavigate();

  const pageActions = useMemo((): ActionButtons[] => {
    return [
      {
        label: 'Quote',
        startIcon: Add,
        onClick: () => navigate(paths.quotes.addQuote.href()),
      },
    ];
  }, [navigate]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Quotes" endAdornment={<PageTitleActionButtons actions={pageActions} />} />
      </PageHeader>

      <PageContent>
        <QuotesContent />
      </PageContent>
    </PageContainer>
  );
};

export default QuotesIndex;
