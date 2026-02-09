import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, TextField } from '@mui/material';
import { CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { ReactElement } from 'react';

interface NodifiTableSearchProps {
  searchTerm: string;
  onChange: (value: string) => void;
  onSearch: (value: string) => void;
  view?: TypeOfCrmEnumsListViewOption;
  onViewChange?: (view: TypeOfCrmEnumsListViewOption) => void;
}

const viewOptions: { label: string; value: TypeOfCrmEnumsListViewOption }[] = [
  { label: 'Recently Viewed', value: CrmEnumsListViewOption.RecentlyViewed },
  { label: 'All', value: CrmEnumsListViewOption.All },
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
