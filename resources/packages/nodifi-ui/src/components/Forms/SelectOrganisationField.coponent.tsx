import { Autocomplete, AutocompleteProps } from '@mui/material';
import { CrmEnumsListViewOption } from '@nodifi/types';
import { useEffect, useMemo, useState } from 'react';
import { useDebounce, useGetCrmOrganisations } from '../../hooks';

const CREATE_NEW_OPTION = { id: '__CREATE_NEW__', name: '+ Create New' } as const;
type OrganisationOption = { id: string; name: string };

interface SelectOrganisationFieldProps extends Omit<
  AutocompleteProps<OrganisationOption, false, boolean | undefined, false>,
  'loading' | 'getOptionLabel' | 'onInputChange' | 'options' | 'filterOptions' | 'renderOption' | 'onChange' | 'value'
> {
  value?: string;
  displayCreateNew: boolean;
  onChange?: (value: OrganisationOption) => void;
  onCreateNew?: () => void;
  onClear?: () => void;
  defaultSelectedOrganisation?: OrganisationOption | null;
  groupId?: string;
}

export const SelectOrganisationField = ({
  displayCreateNew = false,
  defaultSelectedOrganisation = null,
  onChange,
  onCreateNew,
  onClear,
  ...props
}: SelectOrganisationFieldProps) => {
  const [inputValue, setInputValue] = useState(defaultSelectedOrganisation?.name || '');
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

  const [selectedOrganisation, setSelectedOrganisation] = useState<OrganisationOption | null>(
    defaultSelectedOrganisation
  );

  // Clears the form field if the value is removed outside this commponent.
  useEffect(() => {
    if (!props.value) {
      setSelectedOrganisation(null);
      setInputValue('');
    }
  }, [props.value]);

  return (
    <Autocomplete
      {...props}
      loading={isFetching}
      filterOptions={(x) => x}
      isOptionEqualToValue={(option, value) => option.id === value.id}
      getOptionKey={(option) => option.id}
      getOptionLabel={(option) => option.name || 'Unknown Organisation'}
      onInputChange={(_, newInputValue) => setInputValue(newInputValue)}
      options={organisationOptions || []}
      value={selectedOrganisation || null}
      onChange={(_, newValue) => {
        setSelectedOrganisation(newValue);
        setInputValue('');
        if (newValue?.id === CREATE_NEW_OPTION.id) {
          onCreateNew?.();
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
