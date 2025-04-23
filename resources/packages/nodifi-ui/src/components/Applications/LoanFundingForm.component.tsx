import { ToggleButton } from '@mui/material';
import { EnumsApplicationsProductType } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Control, UseFormSetValue, UseFormWatch } from 'react-hook-form';
import { isRequiredAmountEnabled } from '../../constants';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

interface LoanFundingFormProps {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>;
  setValue: UseFormSetValue<EditLoanSpecificDetailsSchemaType>;
}

export const LoanFundingForm = ({ control, watch, setValue }: LoanFundingFormProps) => {
  const productType = watch('productType');
  const isCarLoan = watch('isCarLoan');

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
          />
        )}
      />

      <FieldWrapper
        label="Total Amount Financed"
        fieldId="totalAmountFinanced"
        renderField={() => (
          <CurrencyField name="totalAmountFinanced" control={control} allowNegative disabled decimalScale={2} />
        )}
      />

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
