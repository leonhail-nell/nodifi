import { Autocomplete, AutocompleteProps, Chip } from '@mui/material';
import { useState } from 'react';
import { useAccessibleUsers, useDebounce } from '../../hooks';

interface AccessibleUsersFieldProps extends Omit<
  AutocompleteProps<App.Data.UserListData, true, boolean | undefined, false>,
  'loading' | 'getOptionLabel' | 'onInputChange' | 'options' | 'filterOptions' | 'value' | 'multiple'
> {
  value?: string;
  defaultSelectedUsers?: App.Data.UserListData[];
  groupId?: string;
  canOwnApplications?: boolean;
}

export const MultipleAccessibleUsersField = ({
  groupId,
  canOwnApplications = false,
  defaultSelectedUsers = [],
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

  const [selectedUsers, setSelectedUsers] = useState(defaultSelectedUsers);

  return (
    <Autocomplete
      {...props}
      multiple
      loading={isFetching}
      filterOptions={(x) => x}
      isOptionEqualToValue={(option, value) => option.id === value.id}
      getOptionLabel={(option) => option.name || option.email || 'Unknown User'}
      onInputChange={(_, newInputValue) => setInputValue(newInputValue)}
      options={users?.data || []}
      value={selectedUsers}
      onChange={(event, newValue, reason) => {
        setSelectedUsers(newValue);
        setInputValue('');
        onChange?.(event, newValue, reason);
      }}
      renderValue={(value, getTagProps) =>
        value.map((option: App.Data.UserListData, index: number) => (
          <Chip label={option.name} size="small" {...getTagProps({ index })} key={option.id} />
        ))
      }
    />
  );
};
