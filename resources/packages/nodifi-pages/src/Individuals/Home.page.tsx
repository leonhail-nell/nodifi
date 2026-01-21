import {
  HomeContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  useGetIndividualHome,
  useValidatedParams,
} from '@nodifi/ui';

const Home = () => {
  const { individual } = useValidatedParams(['individual']);
  const { isLoading } = useGetIndividualHome(individual, { throwOnError: true });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Home'} />
      </PageHeader>
      <PageContent spacing={2}>
        <HomeContent />
      </PageContent>
    </PageContainer>
  );
};

export default Home;
