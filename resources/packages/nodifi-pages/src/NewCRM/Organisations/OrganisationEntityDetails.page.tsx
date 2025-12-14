import { NewCrmHeading, OrganisationEntityDetailsContent, PageContainer, PageContent, PageHeader } from '@nodifi/ui';

const OrganisationEntityDetails = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent>
        <OrganisationEntityDetailsContent />
      </PageContent>
    </PageContainer>
  );
};

export default OrganisationEntityDetails;
