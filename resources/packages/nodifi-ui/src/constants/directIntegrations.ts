import { EnablementEnumsIndividualDetailsStatus } from '@nodifi/types';

export const DirectIntegrationsComplianceColors = {
  [EnablementEnumsIndividualDetailsStatus.Signed]: 'success',
  [EnablementEnumsIndividualDetailsStatus.ManuallySigned]: 'success',
  [EnablementEnumsIndividualDetailsStatus.Sent]: 'info',
  [EnablementEnumsIndividualDetailsStatus.NotSent]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.NotSigned]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Active]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Disabled]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Expired]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Void]: 'warning',
} as const;

export const DirectIntegrationsComplianceBackgrounds = {
  [EnablementEnumsIndividualDetailsStatus.Signed]: 'green.50',
  [EnablementEnumsIndividualDetailsStatus.ManuallySigned]: 'green.50',
  [EnablementEnumsIndividualDetailsStatus.Sent]: 'lightBlue.50',
  [EnablementEnumsIndividualDetailsStatus.NotSent]: 'orange.50',
  [EnablementEnumsIndividualDetailsStatus.NotSigned]: 'orange.50',
  [EnablementEnumsIndividualDetailsStatus.Active]: 'orange.50',
  [EnablementEnumsIndividualDetailsStatus.Disabled]: 'orange.50',
  [EnablementEnumsIndividualDetailsStatus.Expired]: 'orange.50',
  [EnablementEnumsIndividualDetailsStatus.Void]: 'orange.50',
} as const;
