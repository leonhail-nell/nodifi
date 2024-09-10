import { CheckboxField, CurrencyField, FieldWrapper, LayoutGrid } from '@/components';
import { EditLoanSpecificDetailsSchemaType } from '@/schemas';
import { FormControlLabel, FormLabel } from '@mui/material';
import { Control, FieldPath } from 'react-hook-form';

type FeeFinancedRowProps = {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  checkboxFieldName?: FieldPath<EditLoanSpecificDetailsSchemaType>;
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
    <LayoutGrid container columnSpacing={4} breakPoints={{ xs: 4 }} alignItems={'center'}>
      <FormLabel id={`${fieldId}Label`} htmlFor={fieldId} sx={{ marginBottom: 0.5 }}>
        {label}
      </FormLabel>

      <FieldWrapper
        fieldId={fieldId}
        disableHelperText
        renderField={(_, id) => (
          <CurrencyField id={id} name={currencyFieldName} control={control} decimalScale={2} placeholder={'0.00'} />
        )}
      />

      {checkboxFieldName && (
        <FormControlLabel label={'Financed'} control={<CheckboxField control={control} name={checkboxFieldName} />} />
      )}
    </LayoutGrid>
  );
};
