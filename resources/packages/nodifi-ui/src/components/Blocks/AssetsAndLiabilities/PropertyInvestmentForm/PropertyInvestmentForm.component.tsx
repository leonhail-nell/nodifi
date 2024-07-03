import {
  CheckButton,
  CheckButtonField,
  FieldWrapper,
  LayoutGrid,
  PageActions,
  PropertyInvestmentAssetDetailsForm,
  PropertyInvestmentIncomeDetailsForm,
  PropertyInvestmentLiabilityDetailsForm,
} from '@/components';
import { useApplicants } from '@/hooks';
import { addressFieldFormSchema } from '@/schemas';
import { NodifiEnumKindsLiability, TypeOfNodifiEnumKindsLiability } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Add } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo } from 'react';
import { FormProvider, useFieldArray, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';

export type PropertyInvestmentFormProps = {
  kind: string;
  liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-19' | '13-20'>;
  household?: boolean;
};

const propertyInvestmentFormSchema = z.object({
  assignTo: z.array(z.string()).min(1, { message: 'Assigned to is required' }),
  assetDetails: z.object({
    kind: z.string(),
    assetValue: z.string(),
    address: addressFieldFormSchema,
  }),
  liabilityDetails: z.array(
    z.object({
      kind: z.union([
        z.literal(NodifiEnumKindsLiability.LineOfCreditSecured),
        z.literal(NodifiEnumKindsLiability.MortgageInvestment),
      ]),
      description: z.string(),
      amountOwing: z.string(),
      creditLimit: z.string(),
      amountFinanced: z.string(),
      financialInstitution: z.string().nullable(),
      otherInstitution: z.string(),
      toBePaidOut: z.boolean().nullable(),
      paymentAmount: z.string(),
      paymentFrequency: z.string().nullable(),
    })
  ),
  incomeDetails: z.object({
    startDate: z.string(),
    incomeAmount: z.string(),
    incomePeriod: z.string().nullable(),
    splitRentalIncome: z.boolean().nullable(),
    primaryApplicant: z.object({
      percentage: z.string(),
      amount: z.string(),
    }),
  }),
});

export type PropertyInvestmentFormSchemaType = z.infer<typeof propertyInvestmentFormSchema>;

const MAX_LIABILITIES = 50;

export const PropertyInvestmentForm = ({ kind, liability, household = false }: PropertyInvestmentFormProps) => {
  const { application } = useParams();
  const { data: applicants, isSuccess } = useApplicants(application);
  const navigate = useNavigate();

  const methods = useForm<PropertyInvestmentFormSchemaType>({
    resolver: zodResolver(propertyInvestmentFormSchema),
    defaultValues: {
      assignTo: [],
      assetDetails: {
        kind,
        assetValue: '',
        address: {
          placeId: undefined,
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
      },
      liabilityDetails: liability
        ? [
            {
              kind: liability,
              description: '',
              amountOwing: '',
              creditLimit: '',
              amountFinanced: '',
              financialInstitution: null,
              otherInstitution: '',
              toBePaidOut: null,
              paymentAmount: '',
              paymentFrequency: null,
            },
          ]
        : [],
      incomeDetails: {
        startDate: '',
        incomeAmount: '',
        incomePeriod: null,
        splitRentalIncome: null,
        primaryApplicant: {
          percentage: '',
          amount: '',
        },
      },
    },
    mode: 'onBlur',
  });
  const {
    control,
    setValue,
    handleSubmit,
    formState: { errors },
  } = methods;

  const {
    fields: liabilities,
    append: appendLiability,
    remove: removeLiability,
  } = useFieldArray({
    control,
    name: 'liabilityDetails',
  });

  const handleAddLiability = useCallback(
    (liabilityKind: NonNullable<PropertyInvestmentFormProps['liability']>) => {
      appendLiability({
        kind: liabilityKind,
        description: '',
        amountOwing: '',
        creditLimit: '',
        amountFinanced: '',
        financialInstitution: null,
        otherInstitution: '',
        toBePaidOut: null,
        paymentAmount: '',
        paymentFrequency: null,
      });
    },
    [appendLiability]
  );

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => console.log('Success!', data),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit]);

  const showAssignTo = applicants && applicants.length > 1;

  const addLiabilityButtons = useMemo(
    () => [
      {
        value: NodifiEnumKindsLiability.LineOfCreditSecured,
        label: 'Line Of Credit - Secured',
      },
      {
        value: NodifiEnumKindsLiability.MortgageInvestment,
        label: 'Mortgage - Investment',
      },
    ],
    []
  );

  useEffect(() => {
    if (isSuccess && household) {
      setValue(
        'assignTo',
        applicants.map((applicant) => applicant.entity.id)
      );
    }
  }, [applicants, household, isSuccess, setValue]);

  return (
    <Stack height={'100%'}>
      <FormProvider {...methods}>
        <Stack flex={1} spacing={1} mb={3}>
          {showAssignTo && (
            <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
              <FieldWrapper
                label="Assigned to"
                fieldId="assignedTo"
                error={!!errors.assignTo}
                errorMessage={errors.assignTo?.message}
                renderField={() => (
                  <CheckButtonField control={control} name={'assignTo'}>
                    {applicants.map((applicant) => (
                      <CheckButton
                        fullWidth
                        key={applicant.entity.id}
                        title={applicant.entity.name}
                        subtitle={applicant.kind.name}
                        value={applicant.entity.id}
                      />
                    ))}
                  </CheckButtonField>
                )}
              />
            </LayoutGrid>
          )}

          <PropertyInvestmentAssetDetailsForm />

          <Stack spacing={1}>
            <Typography variant={'h3'}>Liability Details</Typography>

            {liabilities.length > 0 ? (
              liabilities.map((liability, index) => (
                <PropertyInvestmentLiabilityDetailsForm
                  index={index}
                  key={liability.id}
                  liability={liability.kind}
                  onRemoveLiability={() => removeLiability(index)}
                />
              ))
            ) : (
              <Typography color={'text.secondary'}>No linked liability.</Typography>
            )}

            {liabilities.length <= MAX_LIABILITIES && (
              <Stack direction={'row'} spacing={2}>
                {addLiabilityButtons.map((l) => (
                  <Button key={l.value} variant="light" startIcon={<Add />} onClick={() => handleAddLiability(l.value)}>
                    {l.label}
                  </Button>
                ))}
              </Stack>
            )}
          </Stack>

          <PropertyInvestmentIncomeDetailsForm
            applicantOneName={applicants?.at(0)?.entity.name}
            applicantTwoName={applicants?.at(1)?.entity.name}
            showSplitIncomeSection={applicants?.length === 2}
          />
        </Stack>
      </FormProvider>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../'),
        }}
      />
    </Stack>
  );
};
