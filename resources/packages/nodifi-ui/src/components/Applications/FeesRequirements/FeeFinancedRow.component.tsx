import { FormLabel } from '@mui/material';
import { Control, FieldPath, FieldValues } from 'react-hook-form';
import { CurrencyFieldWithCheckbox } from '../../Forms/CurrencyFieldWithCheckbox.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

interface FeeFinancedRowProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> {
  control: Control<TFieldValues>;
  currencyFieldName: TName;
  checkboxFieldName: TName;
  fieldId: string;
  label: string;
  disabled?: boolean;
}

export const FeeFinancedRow = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  currencyFieldName,
  checkboxFieldName,
  fieldId,
  label,
  disabled = false,
}: FeeFinancedRowProps<TFieldValues, TName>) => {
  return (
    <>
      <FormLabel id={`${fieldId}Label`} htmlFor={fieldId} sx={{ marginBottom: 0.5 }}>
        {label}
      </FormLabel>

      <FieldWrapper
        fieldId={fieldId}
        disableHelperText
        renderField={(_, id) => (
          <CurrencyFieldWithCheckbox
            id={id}
            name={currencyFieldName}
            control={control}
            checkboxName={checkboxFieldName}
            checkboxLabel={'Financed'}
            decimalScale={2}
            placeholder={'0.00'}
            disabled={disabled}
          />
        )}
      />
    </>
  );
};
