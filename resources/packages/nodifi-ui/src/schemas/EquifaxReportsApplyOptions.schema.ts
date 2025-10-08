import {
  EquifaxEnumsCommercialAccountTypeCode,
  EquifaxEnumsConsentAndReport,
  EquifaxEnumsConsumerAccountTypeCode,
  EquifaxEnumsFormRequestPermissionType,
} from '@nodifi/types';
import { removeNonNumeric } from '@nodifi/utils';
import z from 'zod';

export const EquifaxReportsApplyOptionsSchema = z.object({
  accountTypeCode: z.nativeEnum(
    { ...EquifaxEnumsConsumerAccountTypeCode, ...EquifaxEnumsCommercialAccountTypeCode },
    { required_error: 'Account Type is required' }
  ),
  enquiryAmount: z.string().transform((val) => removeNonNumeric(val) || '0'),
  permissionType: z.nativeEnum(EquifaxEnumsFormRequestPermissionType, {
    required_error: 'Permission Type is required',
  }),
  scorecardId: z.array(z.string()).min(1, { message: 'Please select atleast 1 scorecard.' }),
  consentAndReport: z.array(z.string()).refine(
    (value) => {
      return value.includes(EquifaxEnumsConsentAndReport.Default);
    },
    {
      message: 'Please accept the written consent to access',
    }
  ),
});

export type EquifaxReportsApplyOptionsSchemaType = z.infer<typeof EquifaxReportsApplyOptionsSchema>;
