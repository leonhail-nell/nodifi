import { Autocomplete, AutocompleteProps, TextField } from '@mui/material';
import { useState } from 'react';
import { useAccessibleUsers, useDebounce } from '../../hooks';

export const AccessibleUsersField = (
  props: Omit<
    AutocompleteProps<App.Data.UserListData, false, boolean | undefined, false>,
    'loading' | 'getOptionLabel' | 'onInputChange' | 'options' | 'filterOptions' | 'renderInput'
  >
) => {
  const [inputValue, setInputValue] = useState('');
  const deboundedFilter = useDebounce(inputValue, 400);

  const { data: users, isFetching } = useAccessibleUsers({ filter: deboundedFilter });

  return (
    <Autocomplete
      {...props}
      isOptionEqualToValue={(option, value) => option.id === value.id}
      loading={isFetching}
      getOptionLabel={(option) => option.email}
      onInputChange={(_, newInputValue) => {
        setInputValue(newInputValue);
      }}
      options={users ?? []}
      filterOptions={(x) => x}
      renderInput={(params) => <TextField {...params} />}
    />
  );
};
