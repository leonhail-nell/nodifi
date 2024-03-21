import { EquifaxConsumerAccountTypeEnum } from '@/types';
import z from 'zod';

export const EquifaxReportsApplyOptionsSchema = z.object({
  accountType: z.nativeEnum(EquifaxConsumerAccountTypeEnum, { required_error: 'Account Type is required' }),
  amountRequired: z.string(),
  scorecardIds: z.array(z.string()).min(1, { message: 'Please select atleast 1 scorecard.' }),
  consentAndReportOptions: z.array(z.string()).refine(
    (value) => {
      return value.includes('I have obtained written consent to access this individuals credit file on their behalf.');
    },
    {
      message: 'Please accept the written consent to access',
    }
  ),
});

export type EquifaxReportsApplyOptionsSchemaType = z.infer<typeof EquifaxReportsApplyOptionsSchema>;
