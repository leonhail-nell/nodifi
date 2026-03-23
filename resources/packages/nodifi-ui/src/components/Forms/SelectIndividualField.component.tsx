import { Autocomplete, AutocompleteProps } from '@mui/material';
import { CrmEnumsListViewOption } from '@nodifi/types';
import { useEffect, useMemo, useRef, useState } from 'react';
import { useDebounce, useGetIndividuals } from '../../hooks';

const CREATE_NEW_OPTION = { id: '__CREATE_NEW__', name: '+ Create New' } as const;
type IndividualOption = Pick<App.Crm.Individuals.Data.Responses.IndividualRowData, 'id' | 'name'>;

interface SelectIndividualFieldProps extends Omit<
  AutocompleteProps<IndividualOption, false, boolean | undefined, false>,
  'loading' | 'getOptionLabel' | 'onInputChange' | 'options' | 'filterOptions' | 'renderOption' | 'onChange'
> {
  displayCreateNew?: boolean;
  soleTraders?: boolean;
  onChange?: (value: IndividualOption) => void;
  onCreateNew?: (inputValue?: string) => void;
  onClear?: () => void;
  groupId?: string;
}

export const SelectIndividualField = ({
  displayCreateNew = false,
  soleTraders = false,
  value = null,
  onChange,
  onCreateNew,
  onClear,
  ...props
}: SelectIndividualFieldProps) => {
  const lastSearchText = useRef('');
  const [inputValue, setInputValue] = useState('');
  const debouncedFilter = useDebounce(inputValue, 400);

  const { data: individuals, isFetching } = useGetIndividuals({
    view: CrmEnumsListViewOption.All,
    filter: debouncedFilter,
    sort: 'name',
    order: 1,
    showOnlySoleTraders: soleTraders ? 1 : 0,
    per_page: 20,
  });

  const individualOptions = useMemo((): IndividualOption[] => {
    const options = individuals?.data ?? [];
    return displayCreateNew ? [CREATE_NEW_OPTION, ...options] : options;
  }, [individuals?.data, displayCreateNew]);

  const [selectedIndividual, setSelectedIndividual] = useState<IndividualOption | null>(value);

  // Clears the form field if the value is removed outside this commponent.
  useEffect(() => {
    if (!value) {
      setSelectedIndividual(null);
      setInputValue('');
    }
  }, [value]);

  return (
    <Autocomplete
      {...props}
      loading={isFetching}
      filterOptions={(x) => x}
      isOptionEqualToValue={(option, value) => option.id === value.id}
      getOptionKey={(option) => option.id}
      getOptionLabel={(option) => option.name || 'Unknown Individual'}
      onInputChange={(_, newInputValue, reason) => {
        if (newInputValue === '' && reason === 'clear') {
          onClear?.();
        }

        if (reason === 'input') {
          lastSearchText.current = newInputValue;
        }

        setInputValue(newInputValue);
      }}
      options={individualOptions || []}
      value={selectedIndividual || null}
      onChange={(_, newValue) => {
        setSelectedIndividual(newValue);
        setInputValue('');
        if (newValue?.id === CREATE_NEW_OPTION.id) {
          onCreateNew?.(lastSearchText.current);
        } else if (newValue) {
          onChange?.(newValue);
        } else {
          onClear?.();
        }
      }}
      renderOption={(props, option) => (
        <li
          {...props}
          key={option.id}
          style={{
            fontWeight: option.id === CREATE_NEW_OPTION.id ? 600 : 400,
            color: option.id === CREATE_NEW_OPTION.id ? 'primary' : undefined,
          }}
        >
          {option.name}
        </li>
      )}
    />
  );
};
