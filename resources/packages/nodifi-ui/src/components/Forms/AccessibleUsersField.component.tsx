import { Autocomplete, AutocompleteProps } from '@mui/material';
import { useState } from 'react';
import { useAccessibleUsers, useDebounce } from '../../hooks';

interface AccessibleUsersFieldProps
  extends Omit<
    AutocompleteProps<App.Data.UserListData, false, boolean | undefined, false>,
    'loading' | 'getOptionLabel' | 'onInputChange' | 'options' | 'filterOptions'
  > {
  groupId?: string;
  canOwnApplications?: boolean;
}

export const AccessibleUsersField = ({ groupId, canOwnApplications = false, ...props }: AccessibleUsersFieldProps) => {
  const [inputValue, setInputValue] = useState('');
  const debouncedFilter = useDebounce(inputValue, 400);

  const { data: users, isFetching } = useAccessibleUsers({
    filter: debouncedFilter,
    groupId,
    canOwnApplications,
  });

  return (
    <Autocomplete
      {...props}
      isOptionEqualToValue={(option, value) => option.id === value.id}
      loading={isFetching}
      getOptionLabel={(option) => option.name || option.email || 'Unknown User'}
      onInputChange={(_, newInputValue) => setInputValue(newInputValue)}
      options={users ?? []}
      filterOptions={(x) => x}
      renderInput={props.renderInput}
    />
  );
};
