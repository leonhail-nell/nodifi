import { PageContainer, PageContent, PageHeader, PageTitle, SecuritiesIndexContent } from '@nodifi/ui';

const SecuritiesIndex = () => {
  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Purchases'} />
      </PageHeader>
      <PageContent>
        <SecuritiesIndexContent />
      </PageContent>
    </PageContainer>
  );
};

export default SecuritiesIndex;
