import { Checkbox, CheckboxProps } from '@mui/material';
import { Control, Controller, FieldPath, FieldValues } from 'react-hook-form';

export interface CheckboxFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<CheckboxProps, 'name' | 'onChange'> {
  name: TName;
  control: Control<TFieldValues>;
  onChange?: (value: boolean) => void;
}

export const CheckboxField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  onChange,
  ...checkboxRest
}: CheckboxFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      name={name}
      control={control}
      render={({ field: { ref, value, onChange: setFormState, ...rest } }) => (
        <Checkbox
          {...rest}
          checked={value}
          inputRef={ref}
          onChange={(e) => {
            setFormState(e.target.checked);
            onChange?.(e.target.checked);
          }}
          {...checkboxRest}
        />
      )}
    />
  );
};
