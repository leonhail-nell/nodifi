import {
  IndividualsList,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetIndividualHome,
  useValidatedParams,
} from '@nodifi/ui';

const DuplicateIndividuals = () => {
  const { individual } = useValidatedParams('individual');
  const { isFetching } = useGetIndividualHome(individual);

  return (
    <PageContainer>
      <PageHeader px={2}>
        <PageTitle title={'Duplicate Individuals'} />
      </PageHeader>
      <PageContent>
        <IndividualsList individuals={[]} isLoading={isFetching} />
      </PageContent>
    </PageContainer>
  );
};

export default DuplicateIndividuals;
