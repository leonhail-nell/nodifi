import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { useNavigate } from 'react-router-dom';

export const IncomeIndex = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Income" />
      </PageHeader>

      <PageContent>content</PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../assets-and-liabilities'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../people'),
        }}
      />
    </PageContainer>
  );
};
