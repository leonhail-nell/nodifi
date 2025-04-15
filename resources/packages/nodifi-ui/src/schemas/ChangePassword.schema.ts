import z from 'zod';
import { passwordRequirements } from '../utils';

export const changePasswordSchema = z
  .object({
    password: z.string().min(1, {
      message: 'Password is required',
    }),
    newPassword: z.string().min(1, {
      message: 'New Password is required',
    }),
    confirmNewPassword: z.string().min(1, {
      message: 'Confirm Password is required',
    }),
  })
  .superRefine(({ newPassword, confirmNewPassword }, ctx) => {
    if (newPassword !== confirmNewPassword) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Password did not match',
        path: ['confirmNewPassword'],
      });
    }

    if (newPassword && confirmNewPassword) {
      const requirementsMet = passwordRequirements(newPassword, confirmNewPassword).every(
        (requirement) => requirement.valid
      );

      if (!requirementsMet) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Requirements were not met',
          path: ['newPassword'],
        });
      }
    }
  });

export type ChangePasswordSchemaType = z.infer<typeof changePasswordSchema>;
