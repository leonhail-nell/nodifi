import {
  NewCrmHeading,
  OrganisationIntroducerContent,
  OrganisationTabs,
  PageContainer,
  PageContent,
  PageHeader,
} from '@nodifi/ui';

const OrganisationIntroducer = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <NewCrmHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <OrganisationTabs />
        <OrganisationIntroducerContent />
      </PageContent>
    </PageContainer>
  );
};

export default OrganisationIntroducer;
