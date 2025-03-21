import {
  AddRentalIncomeFormLiabilityDetails,
  AddRentalIncomeFormSplitIncome,
  AddressField,
  CheckButton,
  CheckButtonField,
  CurrencyField,
  DatePickerField,
  FieldWrapper,
  IndividualIncomeDetails,
  LayoutGrid,
  ToggleButtonField,
} from '@/components';
import { DateFormat, IncomeSituationOptions, MAX_LIABILITIES } from '@/constants';
import { EditIncomeFormSchemaType } from '@/schemas';

import {
  NodifiEnumKindsLiability,
  NodifiEnumValuesIncomeSituation,
  TypeOfNodifiEnumKindsLiability,
} from '@/types/enums';
import Add from '@mui/icons-material/Add';
import { Autocomplete, Button, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';

type AddRentalIncomeFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
};

export const AddRentalIncomeForm = ({ applicants, kind }: AddRentalIncomeFormProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
  } = useFormContext<EditIncomeFormSchemaType>();

  const situation = watch('situation');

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
          fieldId={'situation'}
          label={'Income Situation'}
          error={!!errors.situation}
          errorMessage={errors.situation?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'situation'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={IncomeSituationOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={IncomeSituationOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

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

      <Stack spacing={2}>
        <Typography variant={'h4'}>Property Address</Typography>

        <AddressField name={'propertyAddress'} fieldId={'address'} label={'Address'} />
      </Stack>

      {situation === NodifiEnumValuesIncomeSituation.Previous && (
        <IndividualIncomeDetails kind={kind} control={control} register={register} />
      )}

      {twoApplicants && (
        <AddRentalIncomeFormSplitIncome
          showSplitIncomeSection={twoApplicants}
          applicantOneName="Primary Applicant"
          applicantTwoName="Secondary Applicant"
        />
      )}

      <Stack flex={2} spacing={1} mb={3}>
        <Typography variant={'h4'}>Asset Details</Typography>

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
      </Stack>

      <Stack spacing={2}>
        <Typography variant={'h4'}>Liability Details</Typography>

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
  );
};
