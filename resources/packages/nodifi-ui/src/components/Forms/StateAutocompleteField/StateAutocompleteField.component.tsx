import { NodifiEnumValuesState } from '@/types/enums';
import { Autocomplete, createFilterOptions, TextField } from '@mui/material';
import { Control, Controller, FieldPath, FieldValues } from 'react-hook-form';

interface StateAutocompleteFieldProps<
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
> {
  control: Control<TFieldValues>;
  name: TName;
  error?: boolean;
}

export const StateAutocompleteField = <
  TFieldValues extends FieldValues = FieldValues,
  TName extends FieldPath<TFieldValues> = FieldPath<TFieldValues>,
>({
  name,
  error,
  control,
}: StateAutocompleteFieldProps<TFieldValues, TName>) => {
  const filterOptions = createFilterOptions({
    matchFrom: 'start',
  });

  return (
    <Controller
      control={control}
      name={name}
      render={({ field: { ref, onChange, value, ...field } }) => (
        <Autocomplete
          filterOptions={filterOptions}
          value={value ?? null}
          onChange={(_, data) => onChange(data)}
          options={Object.values(NodifiEnumValuesState)}
          renderInput={(params) => <TextField {...params} {...field} error={error} inputRef={ref} />}
        />
      )}
    />
  );
};
