import Calculate from '@mui/icons-material/Calculate';
import LockOpen from '@mui/icons-material/LockOpen';
import { InputAdornment, MenuItem, Select, Stack, ToggleButton } from '@mui/material';
import { EnumsApplicationsProductType } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Control, Controller, UseFormSetValue, useFormState, UseFormWatch } from 'react-hook-form';
import { isRequiredAmountEnabled, SaleTypeOptions } from '../../constants';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

interface LoanFundingFormProps {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>;
  setValue: UseFormSetValue<EditLoanSpecificDetailsSchemaType>;
}

export const LoanFundingForm = ({ control, watch, setValue }: LoanFundingFormProps) => {
  const productType = watch('productType');
  const isCarLoan = watch('isCarLoan');
  const isEffectiveRateAdjusted = watch('isEffectiveRateAdjusted');

  const { errors } = useFormState({ control });

  const isGstExemptVisible = useMemo(
    () => productType === EnumsApplicationsProductType.RentalOperatingLease,
    [productType]
  );

  const isGstFreeAmountVisible = useMemo(
    () =>
      productType === EnumsApplicationsProductType.RentalOperatingLease ||
      productType === EnumsApplicationsProductType.LeaseNovatedLease,
    [productType]
  );

  const isCarLoanVisible = useMemo(() => productType === EnumsApplicationsProductType.LeaseNovatedLease, [productType]);

  const isLctAppliesAndFuelEfficientVisible = useMemo(
    () => isCarLoan && productType === EnumsApplicationsProductType.LeaseNovatedLease,
    [productType, isCarLoan]
  );

  const showIndividualRates = useMemo(
    () =>
      productType === EnumsApplicationsProductType.ConsumerLoan ||
      productType === EnumsApplicationsProductType.PersonalLoan,
    [productType]
  );

  const showBusinessRates = useMemo(
    () =>
      productType !== EnumsApplicationsProductType.ConsumerLoan &&
      productType !== EnumsApplicationsProductType.PersonalLoan,
    [productType]
  );

  const showSaleType = useMemo(
    () =>
      productType !== EnumsApplicationsProductType.PersonalLoan &&
      productType !== EnumsApplicationsProductType.InsurancePremiumFunding &&
      productType !== EnumsApplicationsProductType.BusinessFunding,
    [productType]
  );

  const handleIsCarLoanChanged = useCallback(() => {
    setValue('lctApplies', false);
    setValue('isFuelEfficient', false);
  }, [setValue]);

  return (
    <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, lg: 4 }} alignItems={'center'}>
      <FieldWrapper
        label="Required Amount"
        fieldId="requiredLoanAmount"
        renderField={() => (
          <CurrencyField
            name="requiredLoanAmount"
            control={control}
            disabled={!isRequiredAmountEnabled(productType)}
            decimalScale={2}
            maxValue={799_999_999}
          />
        )}
      />

      {showIndividualRates && (
        <FieldWrapper
          fieldId={'loanRate'}
          label={'Customer Rate'}
          error={!!errors.loanRate}
          errorMessage={errors.loanRate?.message}
          renderField={(error, id) => <PercentageField id={id} control={control} name={'loanRate'} error={error} />}
        />
      )}

      {showIndividualRates && (
        <FieldWrapper
          fieldId={'baseRate'}
          label={'Base Rate'}
          error={!!errors.baseRate}
          errorMessage={errors.baseRate?.message}
          renderField={(error, id) => <PercentageField id={id} control={control} name={'baseRate'} error={error} />}
        />
      )}

      {showBusinessRates && (
        <FieldWrapper
          fieldId={'baseRate'}
          label={'Wholesale Rate'}
          error={!!errors.baseRate}
          errorMessage={errors.baseRate?.message}
          renderField={(error, id) => <PercentageField id={id} control={control} name={'baseRate'} error={error} />}
        />
      )}

      {showBusinessRates && (
        <FieldWrapper
          fieldId={'loanRate'}
          label={'Effective Rate'}
          error={!!errors.loanRate}
          errorMessage={errors.loanRate?.message}
          renderField={(error, id) => (
            <PercentageField
              id={id}
              control={control}
              name={'loanRate'}
              error={error}
              disabled={!isEffectiveRateAdjusted}
              slotProps={{
                htmlInput: {
                  style: { textAlign: 'right' },
                },
                input: {
                  endAdornment: (
                    <Controller
                      control={control}
                      name="isEffectiveRateAdjusted"
                      render={({ field: { onChange, value } }) => (
                        <InputAdornment position={'end'} onClick={() => onChange(!value)}>
                          <Stack direction="row" spacing={1} sx={{ alignItems: 'center' }}>
                            %
                            <Stack direction="row" sx={{ alignItems: 'center' }}>
                              {isEffectiveRateAdjusted ? (
                                <>
                                  <Calculate /> Calculate
                                </>
                              ) : (
                                <>
                                  <LockOpen /> Unlock
                                </>
                              )}
                            </Stack>
                          </Stack>
                        </InputAdornment>
                      )}
                    />
                  ),
                },
              }}
            />
          )}
        />
      )}

      {showSaleType && (
        <FieldWrapper
          fieldId={'saleType'}
          label={'Sale Type'}
          error={!!errors.feeRequirements?.saleType}
          errorMessage={errors.feeRequirements?.saleType?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={`feeRequirements.saleType`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Select
                  id={id}
                  inputRef={ref}
                  error={error}
                  onChange={(e) => onChange(e.target.value)}
                  value={value ?? ''}
                  {...field}
                >
                  {SaleTypeOptions.map((option, index) => (
                    <MenuItem key={index} value={option.value}>
                      {option.label}
                    </MenuItem>
                  ))}
                </Select>
              )}
            />
          )}
        />
      )}

      {isGstExemptVisible && (
        <FieldWrapper
          label="Is GST Exempt"
          fieldId="isGstExempt"
          renderField={() => (
            <ToggleButtonField control={control} name={'isGstExempt'}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          )}
        />
      )}

      {isGstFreeAmountVisible && (
        <FieldWrapper
          label="GST Free Amount"
          fieldId="gstFreeAmount"
          renderField={() => <CurrencyField name="gstFreeAmount" control={control} decimalScale={2} />}
        />
      )}

      {isCarLoanVisible && (
        <FieldWrapper
          label="Is Car Loan"
          fieldId="isCarLoan"
          renderField={() => (
            <ToggleButtonField control={control} name={'isCarLoan'} onChange={handleIsCarLoanChanged}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          )}
        />
      )}

      {isLctAppliesAndFuelEfficientVisible && (
        <FieldWrapper
          label="LCT Applies"
          fieldId="lctApplies"
          renderField={() => (
            <ToggleButtonField control={control} name={'lctApplies'}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          )}
        />
      )}

      {isLctAppliesAndFuelEfficientVisible && (
        <FieldWrapper
          label="Fuel Efficient"
          fieldId="isFuelEfficient"
          renderField={() => (
            <ToggleButtonField control={control} name={'isFuelEfficient'}>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          )}
        />
      )}
    </LayoutGrid>
  );
};
