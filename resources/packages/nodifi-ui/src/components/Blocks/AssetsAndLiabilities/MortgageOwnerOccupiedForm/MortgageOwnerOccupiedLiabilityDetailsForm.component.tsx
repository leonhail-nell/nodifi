import {
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  MortgageOwnerOccupiedFormProps,
  ToggleButtonField,
} from '@/components';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '@/schemas';
import { NodifiEnumValuesFinancialInstitution, NodifiEnumValuesFrequency } from '@/types/enums';
import { Autocomplete, Button, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from 'i18next';
import { Controller, useFormContext } from 'react-hook-form';

type MortgageOwnerOccupiedLiabilityDetailsFormProps = {
  liability: NonNullable<MortgageOwnerOccupiedFormProps['liability']>;
  index: number;
  hideRemoveButton?: boolean;
  onRemoveLiability: () => void;
};

export const MortgageOwnerOccupiedLiabilityDetailsForm = ({
  liability,
  index,
  onRemoveLiability,
  hideRemoveButton = false,
}: MortgageOwnerOccupiedLiabilityDetailsFormProps) => {
  const {
    control,
    formState: { errors },
    register,
    getValues,
  } = useFormContext<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>();

  return (
    <>
      <Stack direction={'row'} justifyContent={'space-between'}>
        <Typography variant={'h6'}>{t(liability, { ns: 'kinds' })}</Typography>

        {!hideRemoveButton && (
          <Button variant={'text'} color={'error'} onClick={onRemoveLiability}>
            Remove
          </Button>
        )}
      </Stack>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Amount Owing'}
          fieldId={'amountOwing'}
          error={!!errors.liabilityDetails?.[index]?.amountOwing}
          errorMessage={errors.liabilityDetails?.[index]?.amountOwing?.message}
          renderField={(error) => (
            <CurrencyField
              id={'amountOwing'}
              control={control}
              error={error}
              name={`liabilityDetails.${index}.amountOwing`}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Amount Financed'}
          fieldId={'amountFinanced'}
          error={!!errors.liabilityDetails?.[index]?.amountFinanced}
          errorMessage={errors.liabilityDetails?.[index]?.amountFinanced?.message}
          renderField={(error) => (
            <CurrencyField
              id={'amountFinanced'}
              control={control}
              error={error}
              name={`liabilityDetails.${index}.amountFinanced`}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Financial Institution'}
          fieldId={'financialInstitution'}
          error={!!errors.liabilityDetails?.[index]?.financialInstitution}
          errorMessage={errors.liabilityDetails?.[index]?.financialInstitution?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={`liabilityDetails.${index}.financialInstitution`}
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

        {getValues(`liabilityDetails.${index}.financialInstitution`) === NodifiEnumValuesFinancialInstitution.Other && (
          <FieldWrapper
            label={'Other Institution'}
            fieldId={'otherInstitution'}
            error={!!errors.liabilityDetails?.[index]?.otherInstitution}
            errorMessage={errors.liabilityDetails?.[index]?.otherInstitution?.message}
            renderField={() => (
              <TextField
                id={'otherInstitution'}
                {...register(`liabilityDetails.${index}.otherInstitution`, { shouldUnregister: true })}
              />
            )}
          />
        )}

        <FieldWrapper
          fieldId={'toBePaidOut'}
          label={'To Be Paid Out?'}
          error={!!errors.liabilityDetails?.[index]?.toBePaidOut}
          errorMessage={errors.liabilityDetails?.[index]?.toBePaidOut?.message}
          renderField={() => (
            <ToggleButtonField
              id={'toBePaidOut'}
              name={`liabilityDetails.${index}.toBePaidOut`}
              control={control}
              shouldUnregister
              exclusive
              clearable
            >
              <ToggleButton value={true}>Yes</ToggleButton>
              <ToggleButton value={false}>No</ToggleButton>
            </ToggleButtonField>
          )}
        />

        <FieldWrapper
          label={'Payment Amount'}
          fieldId={'paymentAmount'}
          error={!!errors.liabilityDetails?.[index]?.paymentAmount}
          errorMessage={errors.liabilityDetails?.[index]?.paymentAmount?.message}
          renderField={(error) => (
            <CurrencyField
              id={'paymentAmount'}
              control={control}
              error={error}
              name={`liabilityDetails.${index}.paymentAmount`}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Payment Frequency'}
          fieldId={'paymentFrequency'}
          error={!!errors.liabilityDetails?.[index]?.paymentFrequency}
          errorMessage={errors.liabilityDetails?.[index]?.paymentFrequency?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={`liabilityDetails.${index}.paymentFrequency`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'paymentFrequency'}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={Object.values(NodifiEnumValuesFrequency)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </LayoutGrid>
    </>
  );
};
