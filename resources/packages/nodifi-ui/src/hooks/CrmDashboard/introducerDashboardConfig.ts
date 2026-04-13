import { CrmDashboardEnumsIntroducerFilterType, TypeOfCrmDashboardEnumsIntroducerFilterType } from '@nodifi/types';
import { createSerializer, parseAsArrayOf, parseAsBoolean, parseAsString, parseAsStringEnum } from 'nuqs';

export const introducerDashboardConfig = {
  lastMonth: parseAsBoolean,
  introducerType: parseAsStringEnum<TypeOfCrmDashboardEnumsIntroducerFilterType>([
    CrmDashboardEnumsIntroducerFilterType.Afx,
    CrmDashboardEnumsIntroducerFilterType.PrivateIntroducer,
  ]),
  introducerGroupIds: parseAsArrayOf(parseAsString),
};

export const introducerDashboardSerializer = createSerializer(introducerDashboardConfig);
