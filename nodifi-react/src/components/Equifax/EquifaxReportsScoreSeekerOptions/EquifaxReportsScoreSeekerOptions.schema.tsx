import { EquifaxConsumerAccountTypeEnum, EquifaxPermissionTypeEnum } from '@/types';
import { EquifaxEnumsScoreSeekerReportType } from '@/types/enums';
import z from 'zod';

export const EquifaxReportsScoreSeekerOptionsSchema = z.object({
  reportType: z.nativeEnum(EquifaxEnumsScoreSeekerReportType, { required_error: 'Report Type is required' }),
  accountType: z.nativeEnum(EquifaxConsumerAccountTypeEnum, { required_error: 'Account Type is required' }),
  amountRequired: z.string(),
  permissionType: z.nativeEnum(EquifaxPermissionTypeEnum, { required_error: 'Permission Type is required' }),
  scorecardIds: z.array(z.string()).min(1, { message: 'Please select atleast 1 scorecard.' }),
  consentAndReportOptions: z.array(z.string()).min(3, { message: 'Please accept all Consent and Report Options' }),
});

export type EquifaxReportsScoreSeekerOptionsSchemaType = z.infer<typeof EquifaxReportsScoreSeekerOptionsSchema>;
