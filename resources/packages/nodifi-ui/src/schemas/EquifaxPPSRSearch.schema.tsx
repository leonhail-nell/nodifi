import { EquifaxEnumsSearchMethod } from '@nodifi/types';
import z from 'zod';

export const EquifaxPPSRSearchSchema = z
  .object({
    searchMethod: z.nativeEnum(EquifaxEnumsSearchMethod, { required_error: 'Search Method is required' }),
    collateralClass: z.string(),
    numberType: z.string().optional().nullable(),
    validateVIN: z.boolean(),
    searchTerm: z.string(),
  })
  .superRefine((data, ctx) => {
    if (!data.searchTerm) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: `${data.searchMethod === EquifaxEnumsSearchMethod.RegistrationNumber ? 'Registration' : 'Serial'} Number is required`,
        path: ['searchTerm'],
      });
    }

    if (data.searchMethod === EquifaxEnumsSearchMethod.SerialNumber) {
      if (data.searchTerm.length < 5) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: `Registration Number must be at least 5 characters`,
          path: ['searchTerm'],
        });
      }
      if (data.numberType === 'VIN' && data.searchTerm.length !== 17) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: `Serial Number Type must be 17 characters`,
          path: ['searchTerm'],
        });
      }
      if (!data.numberType) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: `Serial Number Type is required`,
          path: ['numberType'],
        });
      }
    }

    if (
      data.searchMethod === EquifaxEnumsSearchMethod.RegistrationNumber &&
      (data.searchTerm.length < 15 || data.searchTerm.length > 20)
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: `Registration Number must be 15 to 20 characters`,
        path: ['searchTerm'],
      });
    }
  });

export type EquifaxPPSRSearchSchemaType = z.infer<typeof EquifaxPPSRSearchSchema>;
