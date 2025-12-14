import {
  DealsEnquirySummaryContent,
  DealSummaryHeading,
  DealSummaryTabs,
  PageContainer,
  PageContent,
  PageHeader,
} from '@nodifi/ui';

const DealsEnquirySummary = () => {
  return (
    <PageContainer size={'xl'}>
      <PageHeader>
        <DealSummaryHeading />
      </PageHeader>
      <PageContent spacing={2}>
        <DealSummaryTabs />
        <DealsEnquirySummaryContent />
      </PageContent>
    </PageContainer>
  );
};

export default DealsEnquirySummary;
