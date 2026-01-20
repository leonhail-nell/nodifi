import {
  DealDataContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicationAttribution,
  useValidatedParams,
} from '@nodifi/ui';

const Data = () => {
  const { application } = useValidatedParams('application');

  const { data: attribution, isLoading } = useApplicationAttribution({
    applicationGuid: application,
  });

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant="flexible" title="Data" />
      </PageHeader>
      <PageContent>
        <DealDataContent attribution={attribution ?? null} isLoading={isLoading} />
      </PageContent>
    </PageContainer>
  );
};

export default Data;
