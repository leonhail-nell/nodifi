import { t } from '@nodifi/i18n';
import z from 'zod';
import { Owner } from '../constants';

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
        message: t('common.required', { ns: 'fields', field: 'An owner' }),
        path: ['ownerId'],
      });
    }

    if (owner === Owner.OtherUser && groupId === '') {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'A group' }),
        path: ['groupId'],
      });
    }
  });

export type ApplicationOwnerSchemaType = z.infer<typeof applicationOwnerSchema>;
