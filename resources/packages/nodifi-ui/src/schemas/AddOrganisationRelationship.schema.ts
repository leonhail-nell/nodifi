import { t } from '@nodifi/i18n';
import { CrmEnumsRelationshipType } from '@nodifi/types';
import { z } from 'zod';

export const addOrganisationRelationshipSchema = z
  .object({
    relationshipType: z.enum(
      [
        CrmEnumsRelationshipType.ConnectedOrganisation,
        CrmEnumsRelationshipType.RelatedEntity,
        CrmEnumsRelationshipType.ProfessionalContact,
      ],
      {
        error: t('common.required', { ns: 'fields', field: 'Relationship Type' }),
      }
    ),
    kind: z.string().min(1, t('common.required', { ns: 'fields', field: 'Kind' })),
    organisationId: z.string().min(1, t('common.required', { ns: 'fields', field: 'Organisation' })),
    keyIndividualIds: z.array(z.string()).optional(),
  })
  .superRefine((data, ctx) => {
    if (
      data.relationshipType === CrmEnumsRelationshipType.ConnectedOrganisation &&
      data.keyIndividualIds &&
      data.keyIndividualIds.length > 0
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['keyIndividualIds'],
        message: 'Key individuals are not allowed for connected organisations.',
      });
    }
  });

export type AddOrganisationRelationshipSchemaType = z.infer<typeof addOrganisationRelationshipSchema>;
