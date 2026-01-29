import { t } from '@nodifi/i18n';
import { CrmEnumRelationshipType } from '@nodifi/types';
import { z } from 'zod';

export const addIndividualRelationshipSchema = z
  .object({
    relationshipType: z.enum([CrmEnumRelationshipType.RelatedEntity, CrmEnumRelationshipType.ProfessionalContact], {
      error: t('common.required', { ns: 'fields', field: 'Relationship Type' }),
    }),
    kind: z.string().min(1, t('common.required', { ns: 'fields', field: 'Kind' })),
    individualId: z.string().min(1, t('common.required', { ns: 'fields', field: 'Individual' })),
    throughOrganisationId: z.string().optional().nullable(),
  })
  .superRefine((data, ctx) => {
    if (data.relationshipType === CrmEnumRelationshipType.ProfessionalContact && !data.throughOrganisationId) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['throughOrganisationId'],
        message: t('common.required', { ns: 'fields', field: 'Organisation' }),
      });
    }

    if (data.relationshipType === CrmEnumRelationshipType.RelatedEntity && data.throughOrganisationId) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['throughOrganisationId'],
        message: 'Organisation is not allowed for related entities.',
        fatal: true,
      });
    }
  });

export type AddIndividualRelationshipSchemaType = z.infer<typeof addIndividualRelationshipSchema>;
