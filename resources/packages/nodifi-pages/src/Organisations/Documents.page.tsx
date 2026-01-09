import { OrganisationDocuments, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Documents = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Documents'} />
      </PageHeader>
      <PageContent spacing={2}>
        <OrganisationDocuments />
      </PageContent>
    </PageContainer>
  );
};

export default Documents;
