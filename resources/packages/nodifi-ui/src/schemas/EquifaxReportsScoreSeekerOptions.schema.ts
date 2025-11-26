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
      error: 'Report Type is required',
    }),
    accountTypeCode: z.nativeEnum(EquifaxEnumsConsumerAccountTypeCode, { error: 'Account Type is required' }),
    enquiryAmount: z.string().transform((val) => removeNonNumeric(val) || '0'),
    permissionType: z.nativeEnum(EquifaxEnumsFormRequestPermissionType, {
      error: 'Permission Type is required',
    }),
    scorecardId: z.array(z.string()).min(1, { error: 'Please select atleast 1 scorecard.' }),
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
