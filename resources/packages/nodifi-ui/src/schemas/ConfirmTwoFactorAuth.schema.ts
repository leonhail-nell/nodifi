import z from 'zod';

export const confirmTwoFactorAuthSchema = z.object({
  authenticationCode: z.string().optional(),
  recoveryCode: z.string().optional(),
});

export type ConfirmTwoFactorAuthSchemaType = z.infer<typeof confirmTwoFactorAuthSchema>;
