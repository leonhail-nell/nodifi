import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, TextField } from '@mui/material';
import { ReactElement } from 'react';

export type ViewOption = 'recently_viewed' | 'all';

interface NodifiTableSearchProps {
  searchTerm: string;
  onChange: (value: string) => void;
  onSearch: (value: string) => void;
  view?: ViewOption;
  onViewChange?: (view: ViewOption) => void;
}

const viewOptions: { label: string; value: ViewOption }[] = [
  { label: 'Recently Viewed', value: 'recently_viewed' },
  { label: 'All Deals', value: 'all' },
];

export const NodifiTableSearch = ({
  searchTerm,
  onChange,
  onSearch,
  view,
  onViewChange,
}: NodifiTableSearchProps): ReactElement => {
  const selectedOption = viewOptions.find((opt) => opt.value === view);

  return (
    <Stack direction={'row'} spacing={2} mb={2} paddingX={2}>
      <Box width={300}>
        <Autocomplete
          value={selectedOption}
          isOptionEqualToValue={(option, value) => option?.value === value?.value}
          getOptionLabel={(option) => option?.label ?? ''}
          options={viewOptions}
          onChange={(_, newValue) => {
            if (newValue && onViewChange) {
              onViewChange(newValue.value);
            }
          }}
          renderInput={(params) => <TextField {...params} placeholder="Select" />}
          disableClearable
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
