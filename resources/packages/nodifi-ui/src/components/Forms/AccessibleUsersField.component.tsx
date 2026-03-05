import { Autocomplete, AutocompleteProps } from '@mui/material';
import { useState } from 'react';
import { useAccessibleUsers, useDebounce } from '../../hooks';

interface AccessibleUsersFieldProps extends Omit<
  AutocompleteProps<App.Data.UserListData, false, boolean | undefined, false>,
  'loading' | 'getOptionLabel' | 'onInputChange' | 'options' | 'filterOptions' | 'value' | 'multiple'
> {
  value?: string;
  defaultSelectedUser?: App.Data.UserListData | null;
  groupId?: string;
  canOwnApplications?: boolean;
}

export const AccessibleUsersField = ({
  groupId,
  canOwnApplications = false,
  defaultSelectedUser = null,
  onChange,
  ...props
}: AccessibleUsersFieldProps) => {
  const [inputValue, setInputValue] = useState('');
  const debouncedFilter = useDebounce(inputValue, 400);

  const { data: users, isFetching } = useAccessibleUsers({
    filter: debouncedFilter,
    groupId,
    canOwnApplications,
  });

  const [selectedUser, setSelectedUser] = useState(defaultSelectedUser);

  return (
    <Autocomplete
      {...props}
      loading={isFetching}
      filterOptions={(x) => x}
      isOptionEqualToValue={(option, value) => option.id === value.id}
      getOptionLabel={(option) => option.name || option.email || 'Unknown User'}
      onInputChange={(_, newInputValue) => setInputValue(newInputValue)}
      options={users?.data || []}
      value={selectedUser || null}
      onChange={(event, newValue, reason) => {
        setSelectedUser(newValue);
        setInputValue('');
        onChange?.(event, newValue, reason);
      }}
    />
  );
};
