import {
  EnumsApplicationsApplicationFormType,
  EnumsApplicationsProductType,
  EnumsLeadsPurpose,
  EnumsLeadsSource,
  EnumsTrustType,
  NodifiEnumKindsBusiness,
} from '@nodifi/types';
import { z } from 'zod';

const newContactSchema = z.object({
  firstName: z.string().min(1, 'First name is required'),
  middleName: z.string().nullable().optional(),
  lastName: z.string().min(1, 'Last name is required'),
  phone: z.string().nullable().optional(),
  email: z.string().email('Invalid email address').nullable().optional(),
});

const newOrganisationSchema = z.object({
  entityType: z.nativeEnum(NodifiEnumKindsBusiness, {
    message: 'Entity type is required',
  }),
  trustType: z.nativeEnum(EnumsTrustType).nullable().optional(),
  abn: z.string().optional(),
  legalName: z.string().optional(),
  businessName: z.string().optional(),
  duplicatesChecked: z.boolean().optional(),
});

const applicantSchema = z.object({
  type: z.enum(['individual', 'organisation']),
  id: z.string().optional(),
  isCreatingNew: z.boolean().optional(),
  newContact: newContactSchema.optional(),
  newOrganisation: newOrganisationSchema.optional(),
  duplicatesChecked: z.boolean().optional(),
});

export const createDealSchema = z
  .object({
    assignTo: z.string().min(1, 'Assign To is required'),
    applicationType: z.nativeEnum(EnumsApplicationsApplicationFormType),
    isForBusiness: z.boolean().optional(),
    productType: z.nativeEnum(EnumsApplicationsProductType).nullable().optional(),
    applicant: applicantSchema,
    primaryContactId: z.string().nullable().optional(),
    lead: z
      .object({
        source: z.nativeEnum(EnumsLeadsSource).nullable().optional(),
        amount: z.string().nullable().optional(),
        purpose: z.nativeEnum(EnumsLeadsPurpose).nullable().optional(),
        introducerOrganisationId: z.string().nullable().optional(),
        introducerContactId: z.string().nullable().optional(),
        notes: z.string().nullable().optional(),
      })
      .optional(),
  })
  .superRefine((data, ctx) => {
    // isForBusiness is required when applicationType is Individual
    if (data.applicationType === EnumsApplicationsApplicationFormType.Individual && data.isForBusiness === undefined) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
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
        code: z.ZodIssueCode.custom,
        message: 'Product type is required',
        path: ['productType'],
      });
    }

    // primaryContactId is required when applicationType is Business
    if (data.applicationType === EnumsApplicationsApplicationFormType.Business && !data.primaryContactId) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Primary contact is required for Business applications',
        path: ['primaryContactId'],
      });
    }

    // introducerOrganisationId and introducerContactId are required when source is ReferralPrivateIntroducer
    if (data.lead?.source === EnumsLeadsSource.ReferralPrivateIntroducer) {
      if (!data.lead.introducerOrganisationId) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Introducer organisation is required',
          path: ['lead', 'introducerOrganisationId'],
        });
      }
      if (!data.lead.introducerContactId) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Introducer contact is required',
          path: ['lead', 'introducerContactId'],
        });
      }
    }

    // Applicant validation: either existing ID or new contact/organisation fields required
    if (data.applicant.isCreatingNew) {
      if (data.applicant.type === 'individual') {
        // When creating new individual, validate new contact fields
        if (!data.applicant.newContact?.firstName) {
          ctx.addIssue({
            code: z.ZodIssueCode.custom,
            message: 'First name is required',
            path: ['applicant', 'newContact', 'firstName'],
          });
        }
        if (!data.applicant.newContact?.lastName) {
          ctx.addIssue({
            code: z.ZodIssueCode.custom,
            message: 'Last name is required',
            path: ['applicant', 'newContact', 'lastName'],
          });
        }
      } else if (data.applicant.type === 'organisation') {
        // When creating new organisation, validate organisation fields
        if (!data.applicant.newOrganisation?.entityType) {
          ctx.addIssue({
            code: z.ZodIssueCode.custom,
            message: 'Entity type is required',
            path: ['applicant', 'newOrganisation', 'entityType'],
          });
        }
        if (
          data.applicant.newOrganisation?.entityType === NodifiEnumKindsBusiness.Trust &&
          !data.applicant.newOrganisation?.trustType
        ) {
          ctx.addIssue({
            code: z.ZodIssueCode.custom,
            message: 'Trust type is required',
            path: ['applicant', 'newOrganisation', 'trustType'],
          });
        }
      }
    } else {
      // When selecting existing, validate ID
      if (!data.applicant.id || data.applicant.id.length === 0) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Applicant is required',
          path: ['applicant', 'id'],
        });
      }
    }
  });

export type CreateDealSchemaType = z.infer<typeof createDealSchema>;
export type NewContactSchemaType = z.infer<typeof newContactSchema>;
export type NewOrganisationSchemaType = z.infer<typeof newOrganisationSchema>;
