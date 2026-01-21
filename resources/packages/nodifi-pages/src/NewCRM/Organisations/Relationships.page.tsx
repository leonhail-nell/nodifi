import { PageContainer, PageContent, PageHeader, PageTitle, RelationshipsContent } from '@nodifi/ui';

const Relationships = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Relationships'} />
      </PageHeader>
      <PageContent spacing={2}>
        <RelationshipsContent />
      </PageContent>
    </PageContainer>
  );
};

export default Relationships;
