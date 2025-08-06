import { NodifiCRMEmbeddedToolsPageContent, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

export const NodifiCRMEmbeddedToolsPage = () => {
  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="System Management" />
      </PageHeader>

      <PageContent>
        <NodifiCRMEmbeddedToolsPageContent />
      </PageContent>
    </PageContainer>
  );
};
