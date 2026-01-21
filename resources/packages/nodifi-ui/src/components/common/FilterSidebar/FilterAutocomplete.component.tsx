import { Autocomplete, TextField } from '@mui/material';
import { Control, Controller, FieldError, FieldPath, FieldValues } from 'react-hook-form';
import { AutocompleteFilterFieldConfig } from '../../../types';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

interface FilterAutocompleteProps<TFieldValues extends FieldValues = FieldValues> {
  field: AutocompleteFilterFieldConfig<FieldPath<TFieldValues>>;
  control: Control<TFieldValues>;
  error?: FieldError;
  dynamicOptions?: Array<{ id: string; label: string }>;
  isLoading?: boolean;
}

export const FilterAutocomplete = <TFieldValues extends FieldValues = FieldValues>({
  field,
  control,
  error,
  dynamicOptions,
  isLoading,
}: FilterAutocompleteProps<TFieldValues>) => {
  const options = dynamicOptions || field.options;
  return (
    <FieldWrapper
      fieldId={field.id}
      label={field.label}
      error={!!error}
      errorMessage={error?.message}
      renderField={(fieldError, id) => (
        <Controller
          name={field.id}
          control={control}
          render={({ field: { value, onChange, onBlur } }) => {
            const selectedOptions = field.multiple
              ? options.filter((opt) => value?.includes(opt.id))
              : options.find((opt) => opt.id === value) || null;

            return (
              <Autocomplete
                id={id}
                multiple={field.multiple}
                value={selectedOptions}
                onChange={(_, newValue) => {
                  if (field.multiple && Array.isArray(newValue)) {
                    onChange(newValue.map((v) => v.id));
                  } else if (!field.multiple && newValue && 'id' in newValue) {
                    onChange(newValue.id);
                  } else {
                    onChange(field.multiple ? [] : '');
                  }
                }}
                onBlur={onBlur}
                disableCloseOnSelect
                options={options}
                loading={isLoading}
                disabled={isLoading}
                isOptionEqualToValue={(option, value) => option.id === value.id}
                getOptionLabel={(option) => option.label}
                renderInput={(params) => <TextField {...params} error={!!fieldError} />}
                slotProps={{ chip: { size: 'small' } }}
                selectOnFocus
                filterSelectedOptions
                limitTags={field.limitTags || 2}
              />
            );
          }}
        />
      )}
    />
  );
};
