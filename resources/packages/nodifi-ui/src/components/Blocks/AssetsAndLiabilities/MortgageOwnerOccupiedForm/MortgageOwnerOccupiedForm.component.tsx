import {
  CheckButton,
  CheckButtonField,
  FieldWrapper,
  LayoutGrid,
  MortgageOwnerOccupiedAssetDetailsForm,
  MortgageOwnerOccupiedLiabilityDetailsForm,
  PageActions,
} from '@/components';
import { MAX_LIABILITIES } from '@/constants';
import { useApplicants } from '@/hooks';
import {
  AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType,
  assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema,
} from '@/schemas';
import { NodifiEnumKindsLiability, TypeOfNodifiEnumKindsLiability } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Add } from '@mui/icons-material';
import { Box, Button, Stack, Typography } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { FormProvider, useFieldArray, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export type MortgageOwnerOccupiedFormProps = {
  kind: string;
  liability?: Extract<TypeOfNodifiEnumKindsLiability, '13-21'>;
  household?: boolean;
};

export const MortgageOwnerOccupiedForm = ({ kind, liability, household = false }: MortgageOwnerOccupiedFormProps) => {
  const { application } = useParams();
  const { data: applicants, isSuccess } = useApplicants(application);
  const navigate = useNavigate();

  const methods = useForm<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>({
    resolver: zodResolver(assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema),
    defaultValues: {
      assignTo: [],
      assetDetails: {
        kind,
        assetValue: '',
        ownedOutright: false,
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
    watch,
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

  const handleAddLiability = useCallback(() => {
    appendLiability({
      kind: NodifiEnumKindsLiability.MortgageOwnerOccupied,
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
  }, [appendLiability]);

  const ownedOutright = watch('assetDetails.ownedOutright');

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => console.log('Success!', data),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit]);

  const showAssignTo = applicants && applicants.length > 1;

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

          <MortgageOwnerOccupiedAssetDetailsForm />

          {!ownedOutright && (
            <Stack spacing={1}>
              <Typography variant={'h3'}>Liability Details</Typography>

              {liabilities.length > 0 ? (
                liabilities.map((liability, index) => (
                  <MortgageOwnerOccupiedLiabilityDetailsForm
                    index={index}
                    key={liability.id}
                    liability={liability.kind}
                    hideRemoveButton={index === 0}
                    onRemoveLiability={() => removeLiability(index)}
                  />
                ))
              ) : (
                <Typography color={'text.secondary'}>No linked liability.</Typography>
              )}

              {liabilities.length <= MAX_LIABILITIES && (
                <Box>
                  <Button variant="light" startIcon={<Add />} onClick={handleAddLiability}>
                    Liability
                  </Button>
                </Box>
              )}
            </Stack>
          )}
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
