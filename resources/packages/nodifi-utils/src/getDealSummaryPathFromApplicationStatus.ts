import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { NodifiEnumValuesApplicationStatus, TypeOfNodifiEnumValuesApplicationStatus } from '@nodifi/types';

export const getDealSummaryPathFromApplicationStatus = (
  status: TypeOfNodifiEnumValuesApplicationStatus,
  guid: string
) => {
  // For "New" status, redirect to Enquiry Summary
  if (status === NodifiEnumValuesApplicationStatus.New) {
    return paths.applications.application.summary.enquiry.href(guid);
  }

  // For "Closed - Won" status, redirect to Deal Summary
  if (status === NodifiEnumValuesApplicationStatus.ClosedWon) {
    return paths.applications.application.summary.deal.href(guid);
  }

  // For all other statuses, redirect to Opportunity Summary
  return paths.applications.application.summary.opportunity.href(guid);
};
