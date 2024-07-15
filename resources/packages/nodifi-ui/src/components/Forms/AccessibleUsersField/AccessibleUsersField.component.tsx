import { AccessibleUsersProps } from '@/components';
import { useAccessibleUsers, useDebounce } from '@/hooks';
import { Autocomplete, TextField } from '@mui/material';
import { useState } from 'react';

export const AccessibleUsersInput = (props: AccessibleUsersProps) => {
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
