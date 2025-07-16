import { paths } from '@/routes';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useParams } from 'react-router-dom';

const MonthlyExpenses = () => {
  const { applicationId } = useParams();

  if (!applicationId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.applications.application.href(applicationId)} />

        <PageTitle title={'Monthly Expenses'} />
      </PageHeader>

      <PageContent>monthly expenses</PageContent>
    </PageContainer>
  );
};

export default MonthlyExpenses;
