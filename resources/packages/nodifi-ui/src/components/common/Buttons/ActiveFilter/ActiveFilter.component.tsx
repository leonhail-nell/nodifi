import { FieldWrapper } from '@/components';
import {
  FilterEnumsAuStateFilter,
  FilterMethod,
  FilterMethodItems,
  FilterStateItems,
  FilterStatusItems,
} from '@/constants';
import { FilterEnumsAbrEntityStatus, FilterEnumsAuState, FilterMethod as FilterMethodTypes } from '@/types';
import { FilterList } from '@mui/icons-material';
import {
  Button,
  FormControl,
  MenuItem,
  Popover,
  Select,
  Stack,
  TextField,
  ToggleButton,
  ToggleButtonGroup,
  Typography,
} from '@mui/material';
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
    (value: FilterMethodTypes) =>
      onChange({
        ...data,
        ...(value === FilterMethod.state
          ? {
              state: {
                active: true,
                value: FilterEnumsAuStateFilter.All,
              },
            }
          : {
              postcode: {
                active: false,
                value: '',
              },
            }),
        filterMethod: {
          active: true,
          value: value,
        },
      }),

    [onChange, data]
  );

  const activeFilters = useMemo(() => Object.values(data).filter((property) => property.active).length, [data]);

  return (
    <Stack id="ActiveFilter">
      <Button variant="text" color="inherit" onClick={handleShowFilterPopover}>
        <Stack direction="row" spacing={1} alignItems="center">
          <FilterList fontSize="small" />
          <Typography variant="small">{activeFilters} Active Filters</Typography>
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
          p: 4,
          '& > .MuiPaper-root': {
            borderRadius: '8px',
          },
        }}
      >
        <FormControl fullWidth>
          <Stack direction="column" spacing={2} sx={{ p: 4, width: 400 }}>
            <FieldWrapper
              fieldId="ActiveFilterMethodSelect"
              label={'Location Filter Method'}
              renderField={() => (
                <ToggleButtonGroup
                  fullWidth
                  exclusive
                  value={data.filterMethod.value}
                  id="ActiveFilterMethodSelect"
                  onChange={(_, value: FilterMethodTypes) => {
                    if (value === null) return undefined;
                    handleChangeFilterMethod(value);
                  }}
                >
                  {FilterMethodItems.map((status) => (
                    <ToggleButton key={status.id} value={status.value}>
                      {status.value}
                    </ToggleButton>
                  ))}
                </ToggleButtonGroup>
              )}
            />

            {data.filterMethod.value === FilterMethod.postcode ? (
              <Stack spacing={1}>
                <Typography variant="body1">Postcode</Typography>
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
                />
              </Stack>
            ) : (
              <Stack spacing={1}>
                <Typography variant="body1">State</Typography>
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
                >
                  {FilterStateItems.length &&
                    FilterStateItems.map((state) => (
                      <MenuItem value={state.value} key={state.id}>
                        {state.value}
                      </MenuItem>
                    ))}
                </Select>
              </Stack>
            )}

            <FieldWrapper
              fieldId="ActiveFilterStatusSelect"
              label={'Status'}
              renderField={() => (
                <ToggleButtonGroup
                  fullWidth
                  value={data.status.value}
                  exclusive
                  id="ActiveFilterStatusSelect"
                  onChange={(_, value: FilterEnumsAbrEntityStatus) => {
                    if (value === null) return undefined;
                    onChange({
                      ...data,
                      status: {
                        active: true,
                        value: value,
                      },
                    });
                  }}
                >
                  {FilterStatusItems.map((status) => (
                    <ToggleButton key={status.id} value={status.value}>
                      {status.value}
                    </ToggleButton>
                  ))}
                </ToggleButtonGroup>
              )}
            />

            <Stack direction="row" justifyContent="flex-end" alignItems="center" spacing={1}>
              <Button variant="contained" onClick={onClear}>
                Clear Filters
              </Button>
            </Stack>
          </Stack>
        </FormControl>
      </Popover>
    </Stack>
  );
};
