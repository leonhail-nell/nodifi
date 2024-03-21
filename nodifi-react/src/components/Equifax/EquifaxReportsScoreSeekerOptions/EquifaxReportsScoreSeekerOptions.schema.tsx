import { EquifaxConsumerAccountTypeEnum } from '@/types';
import { EquifaxEnumsFormRequestPermissionType, EquifaxEnumsFormRequestScoreSeekerReportType } from '@/types/enums';
import z from 'zod';

export const EquifaxReportsScoreSeekerOptionsSchema = z.object({
  reportType: z.nativeEnum(EquifaxEnumsFormRequestScoreSeekerReportType, { required_error: 'Report Type is required' }),
  accountType: z.nativeEnum(EquifaxConsumerAccountTypeEnum, { required_error: 'Account Type is required' }),
  amountRequired: z.string(),
  permissionType: z.nativeEnum(EquifaxEnumsFormRequestPermissionType, {
    required_error: 'Permission Type is required',
  }),
  scorecardIds: z.array(z.string()).min(1, { message: 'Please select atleast 1 scorecard.' }),
});

export type EquifaxReportsScoreSeekerOptionsSchemaType = z.infer<typeof EquifaxReportsScoreSeekerOptionsSchema>;
