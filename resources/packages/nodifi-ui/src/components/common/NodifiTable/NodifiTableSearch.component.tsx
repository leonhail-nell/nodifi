import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, TextField } from '@mui/material';
import { ReactElement } from 'react';

interface NodifiTableSearchProps {
  searchTerm: string;
  onChange: (value: string) => void;
  onSearch: (value: string) => void;
}

export const NodifiTableSearch = ({ searchTerm, onChange, onSearch }: NodifiTableSearchProps): ReactElement => {
  return (
    <Stack direction={'row'} spacing={2} mb={2} paddingX={2}>
      <Box width={300}>
        <Autocomplete
          value={'Recently Viewed'}
          isOptionEqualToValue={(option, value) => value === option}
          options={['Recently Viewed', 'All Applications', 'My Applications']}
          renderInput={(params) => <TextField {...params} placeholder="Select" />}
        />
      </Box>
      <TextField
        fullWidth
        placeholder={'Search this list'}
        value={searchTerm}
        onChange={(e) => {
          onChange(e.target.value);
          onSearch(e.target.value);
        }}
        onKeyDown={(e) => e.key === 'Enter' && onSearch(searchTerm)}
        slotProps={{ input: { startAdornment: <SearchOutlined sx={{ color: 'text.secondary' }} /> } }}
      />
    </Stack>
  );
};
