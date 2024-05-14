import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { useNavigate } from 'react-router-dom';

export const AssetsAndLiabilitiesIndex = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Assets & Liabilities" />
      </PageHeader>

      <PageContent>content</PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../expenses'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../income'),
        }}
      />
    </PageContainer>
  );
};
