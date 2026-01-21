import { IndividualRelationshipsContent, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Relationships = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Introducer'} />
      </PageHeader>
      <PageContent>
        <IndividualRelationshipsContent />
      </PageContent>
    </PageContainer>
  );
};

export default Relationships;
