import { EquifaxEnumsConsentAndReport, EquifaxEnumsConsumerAccountTypeCode } from '@/types/enums';
import z from 'zod';

export const EquifaxReportsApplyOptionsSchema = z.object({
  accountTypeCode: z.nativeEnum(EquifaxEnumsConsumerAccountTypeCode, { required_error: 'Account Type is required' }),
  enquiryAmount: z.string(),
  scorecardId: z.array(z.string()).min(1, { message: 'Please select atleast 1 scorecard.' }),
  consentAndReport: z.array(z.string()).refine(
    (value) => {
      return value.includes(EquifaxEnumsConsentAndReport.Consumer);
    },
    {
      message: 'Please accept the written consent to access',
    }
  ),
});

export type EquifaxReportsApplyOptionsSchemaType = z.infer<typeof EquifaxReportsApplyOptionsSchema>;
