import {
  AddRentalIncomeFormLiabilityDetails,
  AddRentalIncomeFormSplitIncome,
  AddressField,
  CheckButton,
  CheckButtonField,
  CurrencyField,
  DatePickerField,
  FieldWrapper,
  LayoutGrid,
  ToggleButtonField,
} from '@/components';
import { DateFormat, MAX_LIABILITIES } from '@/constants';
import {
  IndividualIncomeDetailsFormSchemaType,
  IndividualIncomeOverviewFormSchemaType,
  IndividualIncomeRentalAssetDetailsFormSchemaType,
} from '@/schemas';
import { NodifiEnumKindsLiability, NodifiEnumKindsPart, TypeOfNodifiEnumKindsLiability } from '@/types/enums';
import { Add } from '@mui/icons-material';
import { Box, Button, Stack, ToggleButton, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';

type AddRentalIncomeFormProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
};

export const AddRentalIncomeForm = ({ applicants }: AddRentalIncomeFormProps) => {
  const {
    formState: { errors },
    control,
  } = useFormContext<
    IndividualIncomeRentalAssetDetailsFormSchemaType &
      IndividualIncomeOverviewFormSchemaType &
      IndividualIncomeDetailsFormSchemaType
  >();

  const {
    fields: liabilities,
    append: appendLiability,
    remove: removeLiability,
  } = useFieldArray({
    control,
    name: 'individualIncomeRentalAssetDetails.liabilityDetails',
  });

  const handleAddLiability = useCallback(
    (liabilityKind: Extract<TypeOfNodifiEnumKindsLiability, '13-19' | '13-20'>) => {
      appendLiability({
        id: null,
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

  const twoApplicants = applicants && applicants.length === 2;

  const hasNonBorrowingSpouse = useMemo(
    () => applicants.some((applicant) => applicant.kind.id === NodifiEnumKindsPart.NonBorrowingSpouse),
    [applicants]
  );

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

  return (
    <Stack spacing={2}>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          fieldId={'startDate'}
          label={'Start Date'}
          error={!!errors.individualIncome?.startDate}
          errorMessage={errors.individualIncome?.startDate?.message}
          renderField={(error, id) => (
            <DatePickerField
              id={id}
              control={control}
              name="individualIncome.startDate"
              disableFuture
              format={DateFormat.DAY_MONTH_YEAR}
              error={error}
            />
          )}
        />
      </LayoutGrid>

      <Box>
        <Typography variant={'h4'}>Property Address</Typography>

        <AddressField name={'propertyAddress'} fieldId={'address'} label={'Address'} />
      </Box>

      {twoApplicants && (
        <AddRentalIncomeFormSplitIncome
          showSplitIncomeSection={twoApplicants && hasNonBorrowingSpouse}
          applicantOneName="Primary Applicant"
          applicantTwoName="Secondary Applicant"
        />
      )}

      <Stack flex={1} spacing={1} mb={3}>
        {twoApplicants && (
          <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              label="Assigned to"
              fieldId="assignedTo"
              error={!!errors.individualIncomeRentalAssetDetails?.assignedTo}
              errorMessage={errors.individualIncomeRentalAssetDetails?.assignedTo?.message}
              renderField={() => (
                <CheckButtonField control={control} name={'individualIncomeRentalAssetDetails.assignedTo'}>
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

        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
          <FieldWrapper
            label={'Asset Value'}
            fieldId={'assetValue'}
            error={!!errors.individualIncomeRentalAssetDetails?.assetValue}
            errorMessage={errors.individualIncomeRentalAssetDetails?.assetValue?.message}
            renderField={(error, id) => (
              <CurrencyField
                id={id}
                control={control}
                error={error}
                name={'individualIncomeRentalAssetDetails.assetValue'}
              />
            )}
          />

          <FieldWrapper
            fieldId={'ownedOutright'}
            label={'Is this property Owned Outright?'}
            error={!!errors.individualIncomeRentalAssetDetails?.ownedOutright}
            errorMessage={errors.individualIncomeRentalAssetDetails?.ownedOutright?.message}
            renderField={() => (
              <ToggleButtonField
                id={'ownedOutright'}
                name={'individualIncomeRentalAssetDetails.ownedOutright'}
                control={control}
                exclusive
                clearable
              >
                <ToggleButton value={true}>Yes</ToggleButton>
                <ToggleButton value={false}>No</ToggleButton>
              </ToggleButtonField>
            )}
          />
        </LayoutGrid>

        <Stack spacing={1}>
          <Typography variant={'h3'}>Liability Details</Typography>

          {liabilities.length > 0 ? (
            liabilities.map((liability, index) => (
              <AddRentalIncomeFormLiabilityDetails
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
      </Stack>
    </Stack>
  );
};
