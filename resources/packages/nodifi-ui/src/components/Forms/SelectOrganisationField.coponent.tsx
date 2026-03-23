import { Autocomplete, AutocompleteProps } from '@mui/material';
import { CrmEnumsListViewOption } from '@nodifi/types';
import { useEffect, useMemo, useRef, useState } from 'react';
import { useDebounce, useGetCrmOrganisations } from '../../hooks';

const CREATE_NEW_OPTION = { id: '__CREATE_NEW__', name: '+ Create New' } as const;
type OrganisationOption = { id: string; name: string };

interface SelectOrganisationFieldProps extends Omit<
  AutocompleteProps<OrganisationOption, false, boolean | undefined, false>,
  'loading' | 'getOptionLabel' | 'onInputChange' | 'options' | 'filterOptions' | 'renderOption' | 'onChange'
> {
  displayCreateNew: boolean;
  onChange?: (value: OrganisationOption) => void;
  onCreateNew?: (inputValue?: string) => void;
  onClear?: () => void;
  groupId?: string;
}

export const SelectOrganisationField = ({
  displayCreateNew = false,
  value = null,
  onChange,
  onCreateNew,
  onClear,
  ...props
}: SelectOrganisationFieldProps) => {
  const lastSearchText = useRef('');
  const [inputValue, setInputValue] = useState('');
  const debouncedFilter = useDebounce(inputValue, 400);

  const { data: organisations, isFetching } = useGetCrmOrganisations({
    view: CrmEnumsListViewOption.All,
    filter: debouncedFilter,
    sort: 'name',
    order: 1,
    per_page: 20,
  });

  const organisationOptions = useMemo((): OrganisationOption[] => {
    const options = organisations?.data ?? [];
    return displayCreateNew ? [CREATE_NEW_OPTION, ...options] : options;
  }, [organisations?.data, displayCreateNew]);

  const [selectedOrganisation, setSelectedOrganisation] = useState<OrganisationOption | null>(value);

  // Clears the form field if the value is removed outside this commponent.
  useEffect(() => {
    if (!value) {
      setSelectedOrganisation(null);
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
      getOptionLabel={(option) => option.name || 'Unknown Organisation'}
      onInputChange={(_, newInputValue, reason) => {
        if (newInputValue === '' && reason === 'clear') {
          onClear?.();
        }

        if (reason === 'input') {
          lastSearchText.current = newInputValue;
        }

        setInputValue(newInputValue);
      }}
      options={organisationOptions || []}
      value={selectedOrganisation || null}
      onChange={(_, newValue) => {
        setSelectedOrganisation(newValue);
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
