import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';

export const PeopleIndex = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="People" />
      </PageHeader>

      <PageContent>content</PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => undefined,
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => undefined,
        }}
      />
    </PageContainer>
  );
};
