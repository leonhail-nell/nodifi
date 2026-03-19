import SearchOutlined from '@mui/icons-material/SearchOutlined';
import { Autocomplete, Box, Stack, SxProps, TextField, Theme } from '@mui/material';
import { CrmEnumsListViewOption, TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { ReactElement } from 'react';

export interface ViewOption<TView extends string = string> {
  value: TView;
  label?: string;
}

interface NodifiTableSearchProps<TView extends string = string> {
  searchTerm: string;
  onChange: (value: string) => void;
  onSearch: (value: string) => void;
  view?: TView;
  onViewChange?: (view: TView) => void;
  viewOptions?: ViewOption<TView>[];
  enableViews?: boolean;
  sx?: SxProps<Theme>;
}

const defaultViewOptionLabels: Record<string, string> = {
  [CrmEnumsListViewOption.RecentlyViewed]: 'Recently Viewed',
  [CrmEnumsListViewOption.All]: 'All',
  [CrmEnumsListViewOption.AllIntroducers]: 'All Introducers',
  [CrmEnumsListViewOption.UpcomingBirthdays]: 'Upcoming Birthdays',
};

const defaultViewOptions: ViewOption<TypeOfCrmEnumsListViewOption>[] = [
  {
    value: CrmEnumsListViewOption.RecentlyViewed,
    label: defaultViewOptionLabels[CrmEnumsListViewOption.RecentlyViewed],
  },
  { value: CrmEnumsListViewOption.All, label: defaultViewOptionLabels[CrmEnumsListViewOption.All] },
];

export const NodifiTableSearch = <TView extends string = string>({
  searchTerm,
  onChange,
  onSearch,
  view,
  onViewChange,
  viewOptions = defaultViewOptions as ViewOption<TView>[],
  enableViews = true,
  sx,
}: NodifiTableSearchProps<TView>): ReactElement => {
  return (
    <Stack mb={2} paddingX={2} sx={sx} direction={'row'} spacing={2}>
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
