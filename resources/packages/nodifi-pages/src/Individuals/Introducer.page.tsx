import { Stack } from '@mui/material';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import {
  IndividualIntroducerContent,
  MultipleIntroducersTabs,
  OrganisationIntroducerContent,
  PageContainer,
  PageContent,
  PageLoader,
  useGetIndividualIntroducers,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router';
import { useParams } from 'react-router-dom';

const Introducer = () => {
  const { individual } = useValidatedParams('individual');
  const { introducer } = useParams();
  const { data, isLoading } = useGetIndividualIntroducers(individual, { throwOnError: true });
  const navigate = useNavigate();

  const handleChange = useCallback(
    (value: string) => navigate(paths.individuals.individual.introducer.introducer.href(individual, value)),
    [individual, navigate]
  );

  const introducerUsers = useMemo(() => data?.introducerUsers ?? [], [data?.introducerUsers]);

  const selectedIntroducer = useMemo(
    () => introducerUsers.find((user) => user.id === introducer),
    [introducerUsers, introducer]
  );

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <Stack>
      {data && [data?.soleTraderIntroducerGroup, ...(data?.introducerUsers ?? [])].filter((o) => o).length > 1 && (
        <MultipleIntroducersTabs introducerData={data} activeTab={introducer} onChange={handleChange} />
      )}
      <PageContainer disableGutters={false}>
        <PageContent spacing={2} pt={3}>
          {introducer === 'sole-trader' && data?.soleTraderIntroducerGroup && (
            <OrganisationIntroducerContent introducerData={data.soleTraderIntroducerGroup} isSoleTrader />
          )}
          {selectedIntroducer && <IndividualIntroducerContent introducer={selectedIntroducer} />}
        </PageContent>
      </PageContainer>
    </Stack>
  );
};

export default Introducer;
