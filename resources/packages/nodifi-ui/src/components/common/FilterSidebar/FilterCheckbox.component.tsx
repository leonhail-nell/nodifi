import { FormControlLabel } from '@mui/material';
import { Control, FieldError, FieldPath, FieldValues } from 'react-hook-form';
import { CheckboxFilterFieldConfig } from '../../../types';
import { CheckboxField } from '../../Forms/CheckboxField.component';

interface FilterCheckboxProps<TFieldValues extends FieldValues = FieldValues> {
  field: CheckboxFilterFieldConfig<FieldPath<TFieldValues>>;
  control: Control<TFieldValues>;
  error?: FieldError;
}

export const FilterCheckbox = <TFieldValues extends FieldValues = FieldValues>({
  field,
  control,
  error,
}: FilterCheckboxProps<TFieldValues>) => {
  return (
    <FormControlLabel
      label={field.label}
      control={<CheckboxField control={control} name={field.id} color={error ? 'error' : 'primary'} />}
      sx={(theme) => ({
        '& .MuiFormControlLabel-label': {
          color: error ? theme.palette.error.main : undefined,
        },
      })}
    />
  );
};
