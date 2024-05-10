import { PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';

export const AssetsAndLiabilitiesIndex = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Assets & Liabilities" />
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
