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
  viewOptions?: TypeOfCrmEnumsListViewOption[];
}

const viewOptionLabels: Record<TypeOfCrmEnumsListViewOption, string> = {
  [CrmEnumsListViewOption.RecentlyViewed]: 'Recently Viewed',
  [CrmEnumsListViewOption.All]: 'All',
  [CrmEnumsListViewOption.AllIntroducers]: 'All Introducers',
  [CrmEnumsListViewOption.UpcomingBirthdays]: 'Upcoming Birthdays',
};

const defaultViewOptions: TypeOfCrmEnumsListViewOption[] = [
  CrmEnumsListViewOption.RecentlyViewed,
  CrmEnumsListViewOption.All,
];

export const NodifiTableSearch = ({
  searchTerm,
  onChange,
  onSearch,
  view,
  onViewChange,
  viewOptions = defaultViewOptions,
}: NodifiTableSearchProps): ReactElement => {
  return (
    <Stack direction={'row'} spacing={2} mb={2} paddingX={2}>
      <Box width={300}>
        <Autocomplete
          value={view}
          isOptionEqualToValue={(option, value) => option === value}
          getOptionLabel={(option) => viewOptionLabels[option] ?? ''}
          options={viewOptions}
          onChange={(_, newValue) => {
            if (newValue && onViewChange) {
              onViewChange(newValue);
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
