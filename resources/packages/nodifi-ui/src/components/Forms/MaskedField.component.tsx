import { TextField, TextFieldProps } from '@mui/material';
import { Control, Controller, FieldPath, FieldValues } from 'react-hook-form';
import { PatternFormat, PatternFormatProps } from 'react-number-format';

export interface MaskedFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<PatternFormatProps<TextFieldProps>, 'onChange'> {
  name: TName;
  control: Control<TFieldValues>;
  onChange?: (value: string) => void;
}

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
          onValueChange={(values) => {
            setFormState(values.value);
            onChange?.(values.value);
          }}
          {...field}
          {...rest}
        />
      )}
    />
  );
};
