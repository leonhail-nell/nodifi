import {
  IndividualIntroducerContent,
  OrganisationIntroducerContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PageTitleMeta,
  useGetIndividualIntroducers,
  useValidatedParams,
} from '@nodifi/ui';

const Introducer = () => {
  const { individual } = useValidatedParams('individual');
  const { data, isLoading } = useGetIndividualIntroducers(individual, { throwOnError: true });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        {data?.soleTraderIntroducerGroup ? (
          <PageTitle title={'Introducer'} />
        ) : (
          <PageTitleMeta>
            <title>{`Introducer`}</title>
          </PageTitleMeta>
        )}
      </PageHeader>
      <PageContent spacing={2}>
        {data?.soleTraderIntroducerGroup && (
          <OrganisationIntroducerContent introducerData={data?.soleTraderIntroducerGroup} />
        )}
        {!data?.soleTraderIntroducerGroup && !!data?.introducerUsers.length && (
          <IndividualIntroducerContent introducerData={data?.introducerUsers} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default Introducer;
