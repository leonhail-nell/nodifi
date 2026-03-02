import { clientApi } from '@nodifi/client-api';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router';

interface IndividualIntroducerLoaderProps {
  queryClient: QueryClient;
  individual?: string;
}

export const individualIntroducerLoader = async ({ queryClient, individual }: IndividualIntroducerLoaderProps) => {
  const [individualData, introducersData] = await Promise.all([
    queryClient.fetchQuery<App.Crm.Individuals.Data.Responses.IndividualData>({
      queryKey: ['individuals', individual],
      queryFn: () => clientApi.get(`individuals/${individual}`),
    }),
    queryClient.fetchQuery<App.Crm.Individuals.Data.Responses.IntroducersData>({
      queryKey: ['individuals', individual, 'introducers'],
      queryFn: () => clientApi.get(`individuals/${individual}/introducers`),
    }),
  ]);

  if (
    introducersData?.introducerUsers &&
    !!introducersData.introducerUsers.length &&
    individualData &&
    !individualData?.isSoleTrader
  ) {
    return redirect(
      paths.individuals.individual.introducer.introducer.href(individual, introducersData.introducerUsers.at(0)?.id)
    );
  }

  return null;
};
