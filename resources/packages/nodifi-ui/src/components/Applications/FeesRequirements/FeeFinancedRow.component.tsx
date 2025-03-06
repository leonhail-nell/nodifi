import { CurrencyFieldWithCheckbox, FieldWrapper } from '@/components';
import { EditLoanSpecificDetailsSchemaType } from '@/schemas';
import { FormLabel } from '@mui/material';
import { Control, FieldPath } from 'react-hook-form';

type FeeFinancedRowProps = {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  checkboxFieldName: FieldPath<EditLoanSpecificDetailsSchemaType>;
  currencyFieldName: FieldPath<EditLoanSpecificDetailsSchemaType>;
  fieldId: string;
  label: string;
};

export const FeeFinancedRow = ({
  control,
  checkboxFieldName,
  currencyFieldName,
  fieldId,
  label,
}: FeeFinancedRowProps) => {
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
          />
        )}
      />
    </>
  );
};
