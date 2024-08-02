import { Autocomplete, AutocompleteProps, ChipTypeMap, TextField } from '@mui/material';
import { Control, Controller, FieldPath, FieldValues } from 'react-hook-form';

interface AutocompleteFieldProps<
  Value,
  Multiple extends boolean | undefined,
  DisableClearable extends boolean | undefined,
  FreeSolo extends boolean | undefined,
  ChipComponent extends React.ElementType = ChipTypeMap['defaultComponent'],
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> extends Omit<
    AutocompleteProps<Value, Multiple, DisableClearable, FreeSolo, ChipComponent>,
    'renderInput' | 'onChange'
  > {
  name: TName;
  options: ReadonlyArray<Value>;
  error?: boolean;
  control: Control<TFieldValues>;
}

export const AutocompleteField = <
  Value,
  Multiple extends boolean | undefined,
  DisableClearable extends boolean | undefined,
  FreeSolo extends boolean | undefined,
  ChipComponent extends React.ElementType = ChipTypeMap['defaultComponent'],
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  name,
  error,
  control,
  ...rest
}: AutocompleteFieldProps<Value, Multiple, DisableClearable, FreeSolo, ChipComponent, TFieldValues, TName>) => {
  return (
    <Controller
      control={control}
      name={name}
      render={({ field: { ref, onChange, value, ...field } }) => (
        <Autocomplete
          value={value}
          onChange={(_, data) => onChange(data)}
          renderInput={(params) => <TextField {...params} {...field} error={error} inputRef={ref} />}
          {...rest}
        />
      )}
    />
  );
};
