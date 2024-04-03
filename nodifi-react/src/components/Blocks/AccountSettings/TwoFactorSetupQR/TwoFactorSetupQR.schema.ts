import { z } from 'zod';

export const TwoFactorSetupQRSchema = z.object({
  code: z.string().min(1),
});

export type TwoFactorSetupQRSchemaType = z.infer<typeof TwoFactorSetupQRSchema>;
