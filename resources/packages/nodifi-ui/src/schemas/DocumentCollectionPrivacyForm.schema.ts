import z from 'zod';

export const documentCollectionPrivacyFormSchema = z.object({
  isPrivacyAccepted: z
    .boolean()
    .refine((isPrivacyAccepted) => isPrivacyAccepted, 'You must accept the privacy consent to continue.'),
});

export type DocumentCollectionPrivacyFormSchema = z.infer<typeof documentCollectionPrivacyFormSchema>;
