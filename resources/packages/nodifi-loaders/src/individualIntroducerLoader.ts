import { clientApi } from '@nodifi/client-api';
import { individuals as paths } from '@nodifi/paths/shared/individuals.paths';
import { resolveIntroducerIndividualTabData } from '@nodifi/utils';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router';

interface IndividualIntroducerLoaderProps {
  queryClient: QueryClient;
  individual?: string;
}

export const individualIntroducerLoader = async ({ queryClient, individual }: IndividualIntroducerLoaderProps) => {
  const [introducersData] = await Promise.all([
    queryClient.fetchQuery<App.Crm.Individuals.Data.Responses.IntroducersData>({
      queryKey: ['individuals', individual, 'introducers'],
      queryFn: () => clientApi.get(`individuals/${individual}/introducers`),
    }),
  ]);

  const tabData = resolveIntroducerIndividualTabData(introducersData);

  if (tabData.length) {
    return redirect(paths.individuals.individual.introducer.introducer.href(individual, tabData[0].value));
  }

  return redirect(paths.individuals.individual.home.href(individual));
};
