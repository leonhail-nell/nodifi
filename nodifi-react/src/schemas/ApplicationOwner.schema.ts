import { Owner } from '@/constants';
import { t } from 'i18next';
import z from 'zod';

export const applicationOwnerSchema = z
  .object({
    owner: z.nativeEnum(Owner).or(z.literal('')),
    groupId: z.string(),
    ownerId: z.string(),
  })
  .superRefine(({ owner, ownerId, groupId }, ctx) => {
    if (owner === Owner.OtherUser && ownerId === '') {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('autocomplete.ownerId', { ns: 'fields' }),
        path: ['ownerId'],
      });
    }

    if (owner === Owner.OtherUser && groupId === '') {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('autocomplete.groupId', { ns: 'fields' }),
        path: ['groupId'],
      });
    }
  });

export type ApplicationOwnerSchemaType = z.infer<typeof applicationOwnerSchema>;
