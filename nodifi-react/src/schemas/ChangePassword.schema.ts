import z from 'zod';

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
  });

export type ChangePasswordSchemaType = z.infer<typeof changePasswordSchema>;
