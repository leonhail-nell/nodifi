import Add from '@mui/icons-material/Add';
import { useMemo } from 'react';
import { useNavigate } from 'react-router-dom';
import { PageContainer, PageContent, PageHeader, PageTitle, QuotesContent } from '../../components';

export const QuotesIndex = () => {
  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Quote',
        icon: Add,
        onClick: () => navigate('/quotes/add-quote'),
      },
    ];
  }, [navigate]);

  return (
    <PageContainer disableGutters={false}>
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
