import SearchIcon from '@mui/icons-material/Search';
import { Box, InputAdornment, Stack, TextField } from '@mui/material';
import { ChangeEvent, ComponentPropsWithoutRef, ReactElement, useCallback } from 'react';

interface SearchFieldProps extends ComponentPropsWithoutRef<typeof TextField> {
  defaultValue?: string;
  onSearch?: (value: string) => void;
  endInputAdornment?: ReactElement;
}

export const SearchField = ({ defaultValue, onSearch, endInputAdornment, ...rest }: SearchFieldProps): ReactElement => {
  const handleSearch = useCallback(
    (event: ChangeEvent<HTMLInputElement>) => {
      onSearch?.(event.target?.value);
    },
    [onSearch]
  );

  return (
    <Box>
      <Stack direction="row" spacing={1}>
        <TextField
          {...rest}
          placeholder="Search"
          variant="filled"
          hiddenLabel
          fullWidth
          defaultValue={defaultValue}
          onChange={handleSearch}
          slotProps={{
            htmlInput: { inputMode: 'search' },
            input: {
              startAdornment: (
                <InputAdornment position="start">
                  <SearchIcon sx={{ width: '24px' }} />
                </InputAdornment>
              ),
              endAdornment: <InputAdornment position="end">{endInputAdornment}</InputAdornment>,
              sx: (theme) => ({
                bgcolor: 'transparent',
                paddingY: '8px',
                ':before': { borderBottomColor: theme.palette.grey[300] },
                input: {
                  '&::placeholder': {
                    opacity: 0.6,
                  },
                },
              }),
            },
          }}
          data-testid="searchField"
        />
      </Stack>
    </Box>
  );
};
