import { OrganisationIntroducerContent, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

const Introducer = () => {
  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Introducer'} />
      </PageHeader>
      <PageContent spacing={2}>
        <OrganisationIntroducerContent />
      </PageContent>
    </PageContainer>
  );
};

export default Introducer;
