import { IndividualRelationshipsContent, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Relationships = () => {
  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Relationships'} />
      </PageHeader>
      <PageContent spacing={2}>
        <IndividualRelationshipsContent />
      </PageContent>
    </PageContainer>
  );
};

export default Relationships;
