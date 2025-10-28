import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { ExpensesContent, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router-dom';

const ExpensesIndex = () => {
  const { application } = useParams();
  const navigate = useNavigate();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Expenses" />
      </PageHeader>

      <PageContent>
        <ExpensesContent />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(paths.applications.application.individual.references.href(application)),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate(paths.applications.application.individual.assetsAndLiabilities.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default ExpensesIndex;
