import SearchIcon from '@mui/icons-material/Search';
import { Box, InputAdornment, Stack, TextField } from '@mui/material';
import { ChangeEvent, ReactElement, useCallback } from 'react';
import { SearchFieldProps } from './SearchField.types';

export const SearchField = ({ onSearch, endInputAdornment, ...rest }: SearchFieldProps): ReactElement => {
  const handleSearch = useCallback(
    (event: ChangeEvent<HTMLInputElement>) => {
      if (event.target.value) {
        onSearch(event.target.value);
      }
    },
    [onSearch]
  );

  return (
    <Box>
      <Stack direction="row" spacing={1}>
        <TextField
          {...rest}
          id="SearchField"
          placeholder="Search"
          variant="standard"
          fullWidth
          sx={{
            '& .MuiInputBase-root': {
              height: '45px',
            },
          }}
          onChange={handleSearch}
          InputProps={{
            startAdornment: (
              <InputAdornment position="start">
                <SearchIcon sx={{ width: '18px', ml: '10px' }} />
              </InputAdornment>
            ),
            endAdornment: (
              <InputAdornment position="end" sx={{ mr: '10px' }}>
                {endInputAdornment}
              </InputAdornment>
            ),
          }}
        />
      </Stack>
    </Box>
  );
};
