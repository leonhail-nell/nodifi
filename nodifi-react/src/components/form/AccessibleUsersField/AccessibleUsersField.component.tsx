import { AccessibleUsersProps } from '@/components';
import { useAccessibleUsers } from '@/hooks';
import { Autocomplete, TextField, debounce } from '@mui/material';
import { useMemo, useState } from 'react';

export const AccessibleUsersInput = (props: AccessibleUsersProps) => {
  const [filter, setFilter] = useState('');
  const { data: users, isFetching } = useAccessibleUsers(filter);
  const debouncedSetFilter = useMemo(
    () =>
      debounce((filter) => {
        setFilter(filter);
      }, 400),
    []
  );

  return (
    <Autocomplete
      {...props}
      isOptionEqualToValue={(option, value) => option.id === value.id}
      loading={isFetching}
      getOptionLabel={(option) => option.email}
      onInputChange={(_, newInputValue) => {
        debouncedSetFilter(newInputValue);
      }}
      options={users ?? []}
      filterOptions={(x) => x}
      renderInput={(params) => <TextField {...params} />}
    />
  );
};
