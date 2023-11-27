import { ToggleButtons } from '@/components';
import {
  filterEnumsAuStateFilter,
  filterMethod,
  filterMethodItems,
  filterStateItems,
  filterStatusItems,
} from '@/constants';
import { FilterEnumsAbrEntityStatus, FilterEnumsAuState, FilterMethod } from '@/types';
import FilterAltOutlinedIcon from '@mui/icons-material/FilterAltOutlined';
import { Box, Button, FormControl, MenuItem, Popover, Select, Stack, TextField, Typography } from '@mui/material';
import { MouseEvent, ReactElement, useCallback, useMemo, useRef, useState } from 'react';
import { ActiveFilterProps } from './ActiveFilter.types';

export const ActiveFilter = ({ data, onChange, onClear }: ActiveFilterProps): ReactElement => {
  const showFilterPopover = useRef(false);
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);

  const handleShowFilterPopover = useCallback((event: MouseEvent<HTMLElement>) => {
    setAnchorEl(event.currentTarget);
    showFilterPopover.current = true;
  }, []);

  const handleHideFilterPopover = useCallback(() => {
    setAnchorEl(null);
    showFilterPopover.current = false;
  }, []);

  const handleChangeFilterMethod = useCallback(
    (value: FilterMethod) => {
      if (value === filterMethod.state) {
        onChange({
          ...data,
          state: {
            active: true,
            value: filterEnumsAuStateFilter.All,
          },
          filterMethod: {
            active: true,
            value: value,
          },
        });
      } else {
        onChange({
          ...data,
          postcode: {
            active: false,
            value: '',
          },
          filterMethod: {
            active: true,
            value: value,
          },
        });
      }
    },
    [onChange, data]
  );

  const activeFilters = useMemo(() => Object.values(data).filter((property) => property.active).length, [data]);

  return (
    <Box id="ActiveFilter">
      <Button
        aria-describedby={showFilterPopover.current ? 'hidden-popover' : undefined}
        sx={{ textTransform: 'none', '&> .MuiSvgIcon-root': { width: '20px' } }}
        variant="text"
        onClick={handleShowFilterPopover}
      >
        <Stack direction="row" spacing={0}>
          <FilterAltOutlinedIcon sx={{ height: '23px', width: '18px' }} />
          <span>{activeFilters} Active Filters</span>
        </Stack>
      </Button>
      <Popover
        id="hidden-popover"
        anchorEl={anchorEl}
        open={showFilterPopover.current}
        onClose={handleHideFilterPopover}
        anchorOrigin={{
          vertical: 'bottom',
          horizontal: 'left',
        }}
        sx={{
          '& > .MuiPaper-root': {
            borderRadius: '8px',
          },
        }}
      >
        <Box sx={{ minWidth: 480, minHeight: 346, p: 4 }}>
          <FormControl fullWidth>
            <ToggleButtons
              id="ActiveFilterMethodSelect"
              value={data.filterMethod.value}
              label={'Location Filter Method'}
              onChanged={(value) => handleChangeFilterMethod(value as FilterMethod)}
              items={filterMethodItems}
            />

            {data.filterMethod.value === filterMethod.postcode ? (
              <>
                <Box sx={{ mb: '2px' }}>
                  <Typography variant="h6" sx={{ fontWeight: 600 }}>
                    Postcode
                  </Typography>
                </Box>
                <TextField
                  placeholder="Postcode"
                  id="ActiveFilterPostcodeField"
                  value={data.postcode.value}
                  onChange={(e) =>
                    onChange({
                      ...data,
                      postcode: {
                        active: true,
                        value: e.target.value,
                      },
                    })
                  }
                  size="small"
                  variant="outlined"
                  sx={{ mb: 1 }}
                />
              </>
            ) : (
              <>
                <Box sx={{ mb: '2px' }}>
                  <Typography variant="h6" sx={{ fontWeight: 600 }}>
                    State
                  </Typography>
                </Box>
                <Select
                  id="ActiveFilterStateSelect"
                  value={data.state.value}
                  onChange={(e) =>
                    onChange({
                      ...data,
                      state: {
                        active: true,
                        value: e.target.value as FilterEnumsAuState,
                      },
                    })
                  }
                  sx={{ height: '38px', mb: 1 }}
                >
                  {filterStateItems.length &&
                    filterStateItems.map((state) => (
                      <MenuItem value={state.value} key={state.id}>
                        {state.value}
                      </MenuItem>
                    ))}
                </Select>
              </>
            )}
            <ToggleButtons
              id="ActiveFilterStatusSelect"
              value={data.status.value}
              label={'Status'}
              onChanged={(value) =>
                onChange({
                  ...data,
                  status: {
                    active: true,
                    value: value as FilterEnumsAbrEntityStatus,
                  },
                })
              }
              items={filterStatusItems}
            />
            <Box sx={{ my: 1 }}>
              <Stack direction="row" justifyContent="flex-end" alignItems="center" spacing={2}>
                <Button variant="contained" onClick={onClear} size="large" sx={{ textTransform: 'none' }}>
                  Clear Filters
                </Button>
              </Stack>
            </Box>
          </FormControl>
        </Box>
      </Popover>
    </Box>
  );
};
