import { Autocomplete, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { NodifiEnumKindsLiability, NodifiEnumValuesFinancialInstitution } from '@nodifi/types';
import { itemDoesNotExist, itemExists } from '@nodifi/utils';
import { Controller, useFormContext } from 'react-hook-form';
import { expensesFrequencyOptions } from '../../../constants';
import { AssetsAndLiabilitiesLiabilityFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckButton } from '../../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../../Forms/CheckButtonField/CheckButtonField.component';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

type LiabilityFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  household?: boolean;
  hideToBePaidOut?: boolean;
};

export const LiabilityForm = ({ applicants, kind, hideToBePaidOut = false }: LiabilityFormProps) => {
  const {
    register,
    control,
    watch,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesLiabilityFormSchemaType>();

  const financialInstitution = watch('financialInstitution');

  const showAssignTo = applicants && applicants.length > 1;

  return (
    <Stack flex={1} spacing={2}>
      {showAssignTo && (
        <LayoutGrid columnSpacing={3} rowGap={2} breakPoints={{ xs: 12, md: 6 }}>
          <FieldWrapper
            label={'Assign to'}
            fieldId={'assignedTo'}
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

      <Stack spacing={1}>
        <Typography variant={'h3'}>Liability Details</Typography>

        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
          {itemExists([NodifiEnumKindsLiability.OtherLoan, NodifiEnumKindsLiability.OtherLiability], kind) && (
            <FieldWrapper
              label={'Description'}
              fieldId={'description'}
              error={!!errors.description}
              errorMessage={errors.description?.message}
              renderField={(error) => <TextField id={'description'} {...register('description')} error={error} />}
            />
          )}

          <FieldWrapper
            label={'Amount Owing'}
            fieldId={'amountOwing'}
            error={!!errors.amountOwing}
            errorMessage={errors.amountOwing?.message}
            renderField={(error) => (
              <CurrencyField id={'amountOwing'} control={control} error={error} name={'amountOwing'} />
            )}
          />

          {itemExists(
            [
              NodifiEnumKindsLiability.CreditCard,
              NodifiEnumKindsLiability.FuelCard,
              NodifiEnumKindsLiability.LineOfCreditSecured,
              NodifiEnumKindsLiability.Overdraft,
              NodifiEnumKindsLiability.StoreCard,
              NodifiEnumKindsLiability.LineOfCreditUnsecured,
              NodifiEnumKindsLiability.BuyNowPayLater,
            ],
            kind
          ) && (
            <FieldWrapper
              label={'Credit Limit'}
              fieldId={'creditLimit'}
              error={!!errors.creditLimit}
              errorMessage={errors.creditLimit?.message}
              renderField={(error) => (
                <CurrencyField id={'creditLimit'} control={control} error={error} name={'creditLimit'} />
              )}
            />
          )}

          {itemExists(
            [
              NodifiEnumKindsLiability.InterestFreeNoncard,
              NodifiEnumKindsLiability.LoanAsGuarantor,
              NodifiEnumKindsLiability.PayDayLoan,
              NodifiEnumKindsLiability.UnsecuredPersonalLoan,
              NodifiEnumKindsLiability.OtherLoan,
              NodifiEnumKindsLiability.OtherLiability,
            ],
            kind
          ) && (
            <FieldWrapper
              label={'Amount Financed'}
              fieldId={'amountFinanced'}
              error={!!errors.amountFinanced}
              errorMessage={errors.amountFinanced?.message}
              renderField={(error) => (
                <CurrencyField id={'amountFinanced'} control={control} error={error} name={'amountFinanced'} />
              )}
            />
          )}

          {itemDoesNotExist(
            [NodifiEnumKindsLiability.HECSHELP, NodifiEnumKindsLiability.OutstandingTaxation],
            kind
          ) && (
            <FieldWrapper
              label={'Financial Institution'}
              fieldId={'financialInstitution'}
              error={!!errors.financialInstitution}
              errorMessage={errors.financialInstitution?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'financialInstitution'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'financialInstitution'}
                      onChange={(_, data) => {
                        onChange(data ?? null);
                      }}
                      value={value ?? null}
                      isOptionEqualToValue={(option, value) => option === value}
                      options={Object.values(NodifiEnumValuesFinancialInstitution)}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          )}

          {itemDoesNotExist([NodifiEnumKindsLiability.HECSHELP, NodifiEnumKindsLiability.OutstandingTaxation], kind) &&
            financialInstitution === NodifiEnumValuesFinancialInstitution.Other && (
              <FieldWrapper
                label={'Other Institution'}
                fieldId={'otherInstitution'}
                error={!!errors.otherInstitution}
                errorMessage={errors.otherInstitution?.message}
                renderField={() => <TextField id={'otherInstitution'} {...register('otherInstitution')} />}
              />
            )}

          {!hideToBePaidOut && (
            <FieldWrapper
              fieldId={'toBePaidOut'}
              label={'To Be Paid Out?'}
              error={!!errors.toBePaidOut}
              errorMessage={errors.toBePaidOut?.message}
              renderField={() => (
                <ToggleButtonField id={'toBePaidOut'} name={'toBePaidOut'} control={control} exclusive clearable>
                  <ToggleButton value={true}>Yes</ToggleButton>
                  <ToggleButton value={false}>No</ToggleButton>
                </ToggleButtonField>
              )}
            />
          )}

          <FieldWrapper
            label={'Payment Amount'}
            fieldId={'paymentAmount'}
            error={!!errors.paymentAmount}
            errorMessage={errors.paymentAmount?.message}
            renderField={(error) => (
              <CurrencyField id={'paymentAmount'} control={control} error={error} name={'paymentAmount'} />
            )}
          />

          <FieldWrapper
            label={'Payment Frequency'}
            fieldId={'paymentFrequency'}
            error={!!errors.paymentFrequency}
            errorMessage={errors.paymentFrequency?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'paymentFrequency'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={'paymentFrequency'}
                    onChange={(_, data) => {
                      onChange(data ?? null);
                    }}
                    value={value ?? null}
                    isOptionEqualToValue={(option, value) => option === value}
                    options={expensesFrequencyOptions.map((o) => o.value)}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
