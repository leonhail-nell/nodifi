import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, TextField } from '@mui/material';
import { CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { ReactElement } from 'react';

export interface ViewOption {
  value: TypeOfCrmEnumsListViewOption;
  label?: string;
}

interface NodifiTableSearchProps {
  searchTerm: string;
  onChange: (value: string) => void;
  onSearch: (value: string) => void;
  view?: TypeOfCrmEnumsListViewOption;
  onViewChange?: (view: TypeOfCrmEnumsListViewOption) => void;
  viewOptions?: ViewOption[];
  enableViews?: boolean;
}

const defaultViewOptionLabels: Record<TypeOfCrmEnumsListViewOption, string> = {
  [CrmEnumsListViewOption.RecentlyViewed]: 'Recently Viewed',
  [CrmEnumsListViewOption.All]: 'All',
  [CrmEnumsListViewOption.AllIntroducers]: 'All Introducers',
  [CrmEnumsListViewOption.UpcomingBirthdays]: 'Upcoming Birthdays',
};

const defaultViewOptions: ViewOption[] = [
  {
    value: CrmEnumsListViewOption.RecentlyViewed,
    label: defaultViewOptionLabels[CrmEnumsListViewOption.RecentlyViewed],
  },
  { value: CrmEnumsListViewOption.All, label: defaultViewOptionLabels[CrmEnumsListViewOption.All] },
];

export const NodifiTableSearch = ({
  searchTerm,
  onChange,
  onSearch,
  view,
  onViewChange,
  viewOptions = defaultViewOptions,
  enableViews = true,
}: NodifiTableSearchProps): ReactElement => {
  return (
    <Stack direction={'row'} spacing={2} mb={2} paddingX={2}>
      {enableViews && (
        <Box width={300}>
          <Autocomplete
            value={viewOptions.find((opt) => opt.value === view)}
            isOptionEqualToValue={(option, value) => option.value === value.value}
            getOptionLabel={(option) => option.label ?? defaultViewOptionLabels[option.value] ?? ''}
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
      )}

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
