import { clientApi } from '@nodifi/client-api';
import { getDealSummaryPathFromApplicationStatus } from '@nodifi/utils/src/getDealSummaryPathFromApplicationStatus';
import { QueryClient } from '@tanstack/react-query';
import { redirect } from 'react-router';

interface SummaryLoaderProps {
  queryClient: QueryClient;
  application?: string;
}

export const summaryLoader = async ({ queryClient, application }: SummaryLoaderProps) => {
  const applicationData = await queryClient.fetchQuery<App.Data.Applications.ApplicationData>({
    queryKey: ['applications', application, 'details'],
    queryFn: () => clientApi.get(`applications/${application}`),
  });

  return redirect(getDealSummaryPathFromApplicationStatus(applicationData.status, application!));
};
