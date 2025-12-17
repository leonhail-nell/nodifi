import { NewCrmHeading, PageContainer, PageContent, PageHeader, RelationshipsContent } from '@nodifi/ui';

const Relationships = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <RelationshipsContent />
      </PageContent>
    </PageContainer>
  );
};

export default Relationships;
