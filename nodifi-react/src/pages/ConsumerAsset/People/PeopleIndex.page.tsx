import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { useNavigate } from 'react-router-dom';

export const PeopleIndex = () => {
  const navigate = useNavigate();

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="People" />
      </PageHeader>

      <PageContent>content</PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate('../income'),
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../preferences-and-priorities'),
        }}
      />
    </PageContainer>
  );
};
