import {
  EnablementEnumsIndividualDetailsStatus,
  NodifiEnumValuesApplicationType,
  TypeOfEnablementEnumsIndividualDetailsStatus,
  TypeOfNodifiEnumValuesApplicationType,
} from '@/types/enums';
import { ChipProps } from '@mui/material';

export const IndividualDetailsStatusVariant: Record<
  TypeOfEnablementEnumsIndividualDetailsStatus,
  ChipProps['variant']
> = {
  [EnablementEnumsIndividualDetailsStatus.NotSent]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Sent]: 'info',
  [EnablementEnumsIndividualDetailsStatus.Signed]: 'success',
  [EnablementEnumsIndividualDetailsStatus.NotSigned]: 'warning',
  [EnablementEnumsIndividualDetailsStatus.Active]: 'success',
  [EnablementEnumsIndividualDetailsStatus.Disabled]: 'warning',
};

export const EnablementIndividualApplicationType: TypeOfNodifiEnumValuesApplicationType[] = [
  NodifiEnumValuesApplicationType.ConsumerIndividual,
  NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse,
  NodifiEnumValuesApplicationType.ConsumerJoint,
  NodifiEnumValuesApplicationType.CommercialSoleTrader,
  NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee,
];
