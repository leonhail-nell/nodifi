import { OrganisationIntroducerContent, PageContainer, PageContent, PageHeader, PageTitle } from '@nodifi/ui';

import { PageLoader, useGetOrganisationIntroducers, useValidatedParams } from '@nodifi/ui';

const Introducer = () => {
  const { organisation } = useValidatedParams('organisation');
  const { data: introducerData, isLoading } = useGetOrganisationIntroducers(organisation, { throwOnError: true });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Introducer'} />
      </PageHeader>
      <PageContent spacing={2}>
        {!!introducerData && <OrganisationIntroducerContent introducerData={introducerData} />}
      </PageContent>
    </PageContainer>
  );
};

export default Introducer;
