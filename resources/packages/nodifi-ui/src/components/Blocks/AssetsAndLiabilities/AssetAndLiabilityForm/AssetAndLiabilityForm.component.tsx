import { CheckButton, CheckButtonField, FieldWrapper, LayoutGrid, PageActions } from '@/components';
import { useApplicants } from '@/hooks';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability, TypeOfNodifiEnumKindsLiability } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Add } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';
import { AssetDetails } from './AssetDetails.component';
import { LiabilityDetails } from './LiabilityDetails.component';

export type AssetAndLiabilityFormProps = {
  kind: string;
  liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-11' | '13-9' | '13-10'>;
  household?: boolean;
};

const assetAndLiabilityFormSchema = z.object({
  assignTo: z.array(z.string()).min(1, { message: 'Assigned to is required' }),
  assetDetails: z.object({
    kind: z.string(),
    assetValue: z.string(),
    description: z.string(),
    yearOfManufacture: z.string().nullable(),
    make: z.string(),
    model: z.string(),
  }),
  liabilityDetails: z.object({
    description: z.string(),
    amountOwing: z.string(),
    creditLimit: z.string(),
    amountFinanced: z.string(),
    financialInstitution: z.string().nullable(),
    otherInstitution: z.string(),
    toBePaidOut: z.boolean().nullable(),
    paymentAmount: z.string(),
    paymentFrequency: z.string().nullable(),
  }),
});

export type AssetAndLiabilityFormSchemaType = z.infer<typeof assetAndLiabilityFormSchema>;

export const AssetAndLiabilityForm = ({ kind, liability, household = false }: AssetAndLiabilityFormProps) => {
  const { application } = useParams();
  const { data: applicants, isSuccess } = useApplicants(application);
  const [liabilityKind, setLiabilityKind] = useState(liability);
  const navigate = useNavigate();

  const methods = useForm<AssetAndLiabilityFormSchemaType>({
    resolver: zodResolver(assetAndLiabilityFormSchema),
    defaultValues: {
      assignTo: [],
      assetDetails: {
        kind,
        assetValue: '',
        description: '',
        yearOfManufacture: null,
        make: '',
        model: '',
      },
      liabilityDetails: {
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
    },
    mode: 'onBlur',
  });
  const {
    control,
    setValue,
    handleSubmit,
    formState: { errors },
  } = methods;

  const handleAddLiability = useCallback(
    (liabilityKind: AssetAndLiabilityFormProps['liability']) => setLiabilityKind(liabilityKind),
    []
  );

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => console.log('Success!', data),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit]);

  const showAssignTo = applicants && applicants.length > 1;

  const addLiabilityButtons = useMemo(
    () =>
      kind === NodifiEnumKindsAsset.VehicleMotor
        ? [
            {
              value: NodifiEnumKindsLiability.CarLoan,
              label: 'Car Loan',
            },
            {
              value: NodifiEnumKindsLiability.NovatedLease,
              label: 'Novated Lease',
            },
          ]
        : [
            {
              value: NodifiEnumKindsLiability.OtherAssetLoan,
              label: 'Liability',
            },
          ],
    [kind]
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
        <Stack flex={1}>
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

          <AssetDetails kind={kind} />

          <Stack spacing={1}>
            <Typography variant={'h3'}>Liability Details</Typography>

            {liabilityKind ? (
              <LiabilityDetails liability={liabilityKind} onRemoveLiability={() => setLiabilityKind(undefined)} />
            ) : (
              <>
                <Typography color={'text.secondary'}>No linked liability.</Typography>

                <Stack direction={'row'} spacing={2}>
                  {addLiabilityButtons.map((l) => (
                    <Button
                      key={l.value}
                      variant="light"
                      startIcon={<Add />}
                      onClick={() => handleAddLiability(l.value)}
                    >
                      {l.label}
                    </Button>
                  ))}
                </Stack>
              </>
            )}
          </Stack>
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
