import Add from '@mui/icons-material/Add';
import { Box, Button, Stack, Typography } from '@mui/material';
import { NodifiEnumKindsLiability } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { MAX_LIABILITIES } from '../../../constants';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckButton } from '../../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../../Forms/CheckButtonField/CheckButtonField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { PropertyInvestmentAssetDetailsForm } from './PropertyInvestmentAssetDetailsForm.component';
import { PropertyInvestmentIncomeDetailsForm } from './PropertyInvestmentIncomeDetailsForm.component';
import { PropertyInvestmentLiabilityDetailsForm } from './PropertyInvestmentLiabilityDetailsForm.component';
import { UnmappedLiabilitiesTable } from './UnmappedLiabilitiesTable.component';

type PropertyInvestmentFormProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  unmappedLiabilities?: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData[];
};

export const PropertyInvestmentForm = ({ applicants, unmappedLiabilities = [] }: PropertyInvestmentFormProps) => {
  const {
    control,
    formState: { errors },
    watch,
    setValue,
    getValues,
  } = useFormContext<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>();

  const income = watch('income');

  const {
    fields: liabilities,
    append: appendLiability,
    remove: removeLiability,
  } = useFieldArray({
    control,
    name: 'liabilities',
    keyName: '_id',
  });

  const availableLiabilities = useMemo(
    () =>
      unmappedLiabilities.filter(
        (liability) => !liabilities.some((formLiability) => formLiability.id === liability.id)
      ),
    [liabilities, unmappedLiabilities]
  );

  const handleAddLiability = useCallback(
    (liabilityKind: string) => {
      appendLiability({
        kind: liabilityKind,
        amountOwing: '',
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

  const handleRemoveIncome = useCallback(() => {
    setValue('income', null);
  }, [setValue]);

  const handleAddIncome = useCallback(() => {
    setValue('income', {
      start: null,
      amount: '',
      frequency: null,
      split: {
        splitRentalIncome: false,
        primary: {
          percentage: '100',
          amount: getValues('income.amount'),
        },
      },
    });
  }, [setValue, getValues]);

  const handleMergeLiability = useCallback(
    (liability: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData) => {
      const {
        id,
        kind,
        amountOwing,
        amountFinanced,
        financialInstitution,
        otherInstitution,
        toBePaidOut,
        paymentAmount,
        paymentFrequency,
      } = liability;

      appendLiability({
        amountOwing: amountOwing?.value ?? '',
        amountFinanced: amountFinanced?.value ?? '',
        financialInstitution,
        otherInstitution,
        toBePaidOut,
        paymentAmount: paymentAmount?.value ?? '',
        paymentFrequency,
        kind,
        id,
      });
    },
    [appendLiability]
  );

  return (
    <Stack flex={1} spacing={1} mb={3}>
      {showAssignTo && (
        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            label="Assigned to"
            fieldId="assignedTo"
            error={!!errors.assignedTo}
            errorMessage={errors.assignedTo?.message}
            renderField={() => (
              <CheckButtonField control={control} name={'assignedTo'}>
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

        {availableLiabilities.length > 0 && (
          <UnmappedLiabilitiesTable liabilities={availableLiabilities} onClick={handleMergeLiability} />
        )}
      </Stack>

      <Stack spacing={1}>
        <Typography variant={'h3'}>Income Details</Typography>

        {income !== null ? (
          <PropertyInvestmentIncomeDetailsForm
            applicantOneName={applicants?.at(0)?.entity.name}
            applicantTwoName={applicants?.at(1)?.entity.name}
            showSplitIncomeSection={applicants?.length === 2}
            onRemoveIncomeDetails={handleRemoveIncome}
          />
        ) : (
          <Box>
            <Button variant="light" startIcon={<Add />} onClick={() => handleAddIncome()}>
              Rental Income
            </Button>
          </Box>
        )}
      </Stack>
    </Stack>
  );
};
