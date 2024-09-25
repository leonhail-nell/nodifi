import { MaskedFieldProps } from '@/components';
import { TextField } from '@mui/material';
import { Controller, FieldPath, FieldValues } from 'react-hook-form';
import { PatternFormat } from 'react-number-format';

export const MaskedField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  control,
  name,
  onChange,
  ...rest
}: MaskedFieldProps<TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      render={({ field: { ref, onChange: setFormState, ...field } }) => (
        <PatternFormat
          customInput={TextField}
          inputRef={ref}
          onChange={(e) => {
            setFormState(e.target.value.trim());
            onChange?.(e);
          }}
          {...field}
          {...rest}
        />
      )}
    />
  );
};
