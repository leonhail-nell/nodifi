import { Control, FieldError, FieldPath, FieldValues } from 'react-hook-form';
import { FilterFieldConfig } from '../../../types';
import { FilterAutocomplete } from './FilterAutocomplete.component';
import { FilterCheckbox } from './FilterCheckbox.component';
import { FilterDateRange } from './FilterDateRange.component';

interface FilterFieldProps<TFieldValues extends FieldValues = FieldValues> {
  field: FilterFieldConfig<FieldPath<TFieldValues>>;
  control: Control<TFieldValues>;
  error?: FieldError;
  dynamicOptions?: Array<{ id: string; label: string }>;
  isLoading?: boolean;
}

export const FilterField = <TFieldValues extends FieldValues = FieldValues>({
  field,
  control,
  error,
  dynamicOptions,
  isLoading,
}: FilterFieldProps<TFieldValues>) => {
  switch (field.type) {
    case 'autocomplete':
      return (
        <FilterAutocomplete
          field={field}
          control={control}
          error={error}
          dynamicOptions={dynamicOptions}
          isLoading={isLoading}
        />
      );
    case 'dateRange':
      return <FilterDateRange field={field} control={control} />;
    case 'checkbox':
      return <FilterCheckbox field={field} control={control} error={error} />;
    default:
      return null;
  }
};
