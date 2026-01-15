import { clientApi } from '@nodifi/client-api';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumValuesApplicationStatus } from '@nodifi/types';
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

  // For "New" status, redirect to Enquiry Summary
  if (applicationData.status === NodifiEnumValuesApplicationStatus.New) {
    return redirect(paths.applications.application.summary.enquiry.href(application!));
  }

  // For "Closed - Won" status, redirect to Deal Summary
  if (applicationData?.status === NodifiEnumValuesApplicationStatus.ClosedWon) {
    return redirect(paths.applications.application.summary.deal.href(application!));
  }

  // For all other statuses, redirect to Opportunity Summary
  return redirect(paths.applications.application.summary.opportunity.href(application!));
};
