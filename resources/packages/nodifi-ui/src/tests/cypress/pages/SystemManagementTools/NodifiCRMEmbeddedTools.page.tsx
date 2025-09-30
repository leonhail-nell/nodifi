import {
  NodifiCRMEmbeddedToolsPageContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../../components';

export const NodifiCRMEmbeddedToolsPage = () => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="System Management" />
      </PageHeader>

      <PageContent>
        <NodifiCRMEmbeddedToolsPageContent />
      </PageContent>
    </PageContainer>
  );
};
