import { PageContainer, PageContent, SecuritiesIndexContent } from '@nodifi/ui';

const SecuritiesIndex = () => {
  return (
    <PageContainer sx={{ my: 2 }} size={'xl'}>
      <PageContent>
        <SecuritiesIndexContent />
      </PageContent>
    </PageContainer>
  );
};

export default SecuritiesIndex;
