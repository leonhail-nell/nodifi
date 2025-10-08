import {
  EquifaxEnumsConsumerAccountTypeCode,
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsFormRequestScoreSeekerReportType,
} from '@nodifi/types';
import { removeNonNumeric } from '@nodifi/utils';
import z from 'zod';

export const EquifaxReportsScoreSeekerOptionsSchema = z
  .object({
    reportType: z.nativeEnum(EquifaxEnumsFormRequestScoreSeekerReportType, {
      required_error: 'Report Type is required',
    }),
    accountTypeCode: z.nativeEnum(EquifaxEnumsConsumerAccountTypeCode, { required_error: 'Account Type is required' }),
    enquiryAmount: z.string().transform((val) => removeNonNumeric(val) || '0'),
    permissionType: z.nativeEnum(EquifaxEnumsFormRequestPermissionType, {
      required_error: 'Permission Type is required',
    }),
    scorecardId: z.array(z.string()).min(1, { message: 'Please select atleast 1 scorecard.' }),
  })
  .superRefine(({ reportType, enquiryAmount }, ctx) => {
    if (reportType === EquifaxEnumsFormRequestScoreSeekerReportType.WhatIf && !enquiryAmount) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: `Amount is required`,
        path: ['enquiryAmount'],
      });
    }
  });

export type EquifaxReportsScoreSeekerOptionsSchemaType = z.infer<typeof EquifaxReportsScoreSeekerOptionsSchema>;
