import Add from '@mui/icons-material/Add';
import { quotes as paths } from '@nodifi/paths/shared/quotes.paths';
import { PageContainer, PageContent, PageHeader, PageTitle, QuotesContent } from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';

const QuotesIndex = () => {
  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Quote',
        icon: Add,
        onClick: () => navigate(paths.quotes.addQuote.href()),
      },
    ];
  }, [navigate]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Quotes" actions={pageActions} />
      </PageHeader>

      <PageContent>
        <QuotesContent />
      </PageContent>
    </PageContainer>
  );
};

export default QuotesIndex;
