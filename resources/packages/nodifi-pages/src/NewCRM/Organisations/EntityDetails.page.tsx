import { OrganisationEntityDetailsContent, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const EntityDetails = () => {
  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Organisation Entity Details'} />
      </PageHeader>
      <PageContent>
        <OrganisationEntityDetailsContent />
      </PageContent>
    </PageContainer>
  );
};

export default EntityDetails;
