import { t } from '@nodifi/i18n';
import {
  CrmEnumsEntityType,
  EnumsApplicationsApplicationFormType,
  EnumsApplicationsProductType,
  EnumsLeadsPurpose,
  EnumsLeadsSource,
  EnumsTrustType,
  NodifiEnumKindsBusiness,
} from '@nodifi/types';
import { z } from 'zod';

const newIndividualSchema = z.object({
  firstName: z.string().min(1, 'First name is required'),
  middleName: z.string().nullable().optional(),
  lastName: z.string().min(1, 'Last name is required'),
  phone: z.string().nullable().optional(),
  email: z.string().email('Invalid email address').nullable().optional(),
  isSoleTrader: z.boolean().optional(),
});

const newOrganisationSchema = z.object({
  entityType: z
    .enum(NodifiEnumKindsBusiness, {
      message: 'Entity type is required',
    })
    .nullable(),
  trustType: z.enum(EnumsTrustType).nullable().optional(),
  abn: z
    .string()
    .min(11, { error: t('maskedNumber.abn', { ns: 'fields' }) })
    .or(z.literal(''))
    .optional(),
  acn: z
    .string()
    .min(9, { error: t('maskedNumber.acn', { ns: 'fields' }) })
    .or(z.literal(''))
    .optional(),
  legalName: z.string().min(1, 'Legal entity name is required'),
  businessName: z.string().optional(),
});

const applicantSchema = z.object({
  type: z.enum(CrmEnumsEntityType),
  id: z.string().optional(),
  name: z.string().optional(),
  isCreatingNew: z.boolean().optional(),
  newIndividual: newIndividualSchema.optional(),
  newOrganisation: newOrganisationSchema.optional(),
  hasDuplicates: z.boolean().optional(),
  hasStrictDuplicates: z.boolean().optional(),
  duplicatesChecked: z.boolean().optional(),
});

export const createDealSchema = z
  .object({
    assignTo: z.string().min(1, 'Assign To is required'),
    applicationType: z.enum(EnumsApplicationsApplicationFormType),
    isForBusiness: z.boolean().optional(),
    productType: z.enum(EnumsApplicationsProductType).nullable().optional(),
    applicant: applicantSchema,
    lead: z
      .object({
        source: z.enum(EnumsLeadsSource).nullable().optional(),
        amount: z.string().nullable().optional(),
        purpose: z.enum(EnumsLeadsPurpose).nullable().optional(),
        introducerGroupId: z.string().nullable().optional(),
        introducerUserId: z.string().nullable().optional(),
        introducerSupportUserId: z.string().nullable().optional(),
        notes: z.string().nullable().optional(),
      })
      .optional(),
  })
  .superRefine((data, ctx) => {
    // isForBusiness is required when applicationType is Individual
    if (data.applicationType === EnumsApplicationsApplicationFormType.Individual && data.isForBusiness === undefined) {
      ctx.addIssue({
        code: 'custom',
        message: 'Business use selection is required for Individual applications',
        path: ['isForBusiness'],
      });
    }

    // productType is required when applicationType is Individual or Business
    if (
      (data.applicationType === EnumsApplicationsApplicationFormType.Individual ||
        data.applicationType === EnumsApplicationsApplicationFormType.Business) &&
      !data.productType
    ) {
      ctx.addIssue({
        code: 'custom',
        message: 'Product type is required',
        path: ['productType'],
      });
    }

    // introducerGroupId and introducerUserId are required when source is ReferralPrivateIntroducer or ReferralAssetFinanceExchange
    if (
      data.lead?.source === EnumsLeadsSource.ReferralPrivateIntroducer ||
      data.lead?.source === EnumsLeadsSource.ReferralAssetFinanceExchange
    ) {
      if (!data.lead.introducerGroupId) {
        ctx.addIssue({
          code: 'custom',
          message: 'Introducer organisation is required',
          path: ['lead', 'introducerGroupId'],
        });
      }
      if (!data.lead.introducerUserId) {
        ctx.addIssue({
          code: 'custom',
          message: 'Introducer contact is required',
          path: ['lead', 'introducerUserId'],
        });
      }
    }

    // Applicant validation: either existing ID or new contact/organisation fields required
    if (data.applicant.isCreatingNew) {
      if (data.applicant.type === CrmEnumsEntityType.Individual) {
        // When creating new individual, validate new contact fields
        if (!data.applicant.newIndividual?.firstName) {
          ctx.addIssue({
            code: 'custom',
            message: 'First name is required',
            path: ['applicant', 'newIndividual', 'firstName'],
          });
        }
        if (!data.applicant.newIndividual?.lastName) {
          ctx.addIssue({
            code: 'custom',
            message: 'Last name is required',
            path: ['applicant', 'newIndividual', 'lastName'],
          });
        }
      } else if (data.applicant.type === CrmEnumsEntityType.Organisation) {
        // When creating new organisation, validate organisation fields
        if (!data.applicant.newOrganisation?.entityType) {
          ctx.addIssue({
            code: 'custom',
            message: 'Entity type is required',
            path: ['applicant', 'newOrganisation', 'entityType'],
          });
        }
        if (
          data.applicant.newOrganisation?.entityType === NodifiEnumKindsBusiness.Trust &&
          !data.applicant.newOrganisation?.trustType
        ) {
          ctx.addIssue({
            code: 'custom',
            message: 'Trust type is required',
            path: ['applicant', 'newOrganisation', 'trustType'],
          });
        }
      }

      if (data.applicant.hasStrictDuplicates) {
        ctx.addIssue({
          code: 'custom',
          message: 'Cannot create a new applicant with a duplicate ABN or ACN.',
        });
      } else if (data.applicant.hasDuplicates && !data.applicant.duplicatesChecked) {
        ctx.addIssue({
          code: 'custom',
          message: 'Potential duplicates must be acknowledged.',
          path: ['applicant.duplicatesChecked'],
        });
      }
    } else {
      // When selecting existing, validate ID
      if (!data.applicant.id || data.applicant.id.length === 0) {
        ctx.addIssue({
          code: 'custom',
          message: 'Applicant is required',
          path: ['applicant', 'id'],
        });
      }
    }
  });

export type CreateDealSchemaType = z.infer<typeof createDealSchema>;
