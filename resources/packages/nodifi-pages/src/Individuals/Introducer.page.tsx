import { Stack } from '@mui/material';
import {
  IntroducerUser,
  MultipleIntroducersTabs,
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
import { useMemo, useState } from 'react';

const Introducer = () => {
  const { individual } = useValidatedParams('individual');
  const { data, isLoading } = useGetIndividualIntroducers(individual, { throwOnError: true });
  const [activeTab, setActiveTab] = useState(0);
  const introducerUsers = useMemo(() => data?.introducerUsers ?? [], [data?.introducerUsers]);
  const hasMultipleIntroducers = useMemo(
    () => !data?.soleTraderIntroducerGroup && (data?.introducerUsers || []).length > 1,
    [data?.soleTraderIntroducerGroup, data?.introducerUsers]
  );

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack spacing={4}>
      {hasMultipleIntroducers && (
        <MultipleIntroducersTabs introducerData={introducerUsers} activeTab={activeTab} onSetActiveTab={setActiveTab} />
      )}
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
        <PageContent spacing={2} sx={{ paddingTop: hasMultipleIntroducers ? 0 : 3 }}>
          {data?.soleTraderIntroducerGroup && (
            <OrganisationIntroducerContent introducerData={data.soleTraderIntroducerGroup} />
          )}
          {!data?.soleTraderIntroducerGroup && !!data?.introducerUsers.length && (
            <IntroducerUser introducer={introducerUsers[activeTab]} />
          )}
        </PageContent>
      </PageContainer>
    </Stack>
  );
};

export default Introducer;
