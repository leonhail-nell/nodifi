import { IndividualDocuments, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Documents = () => {
  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Documents'} />
      </PageHeader>
      <PageContent spacing={2}>
        <IndividualDocuments />
      </PageContent>
    </PageContainer>
  );
};

export default Documents;
