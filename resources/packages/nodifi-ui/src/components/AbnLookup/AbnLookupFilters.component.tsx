import FilterList from '@mui/icons-material/FilterList';
import { Button, FormControl, MenuItem, Popover, Select, Stack, ToggleButton, Typography } from '@mui/material';
import { MouseEvent, ReactElement, useCallback, useRef, useState } from 'react';
import { Controller, useForm } from 'react-hook-form';
import {
  LocationFilter,
  LocationFilterOptions,
  LocationFilterOptionsType,
  StateFilterOptions,
  StateFilterOptionsType,
  StatusFilterOptions,
  StatusFilterOptionsType,
} from '../../constants';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedField } from '../Forms/MaskedField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

export type FilterType = {
  location: LocationFilterOptionsType;
  postcode: string;
  state: StateFilterOptionsType;
  status: StatusFilterOptionsType;
};

export interface ActiveFilterProps {
  filters: FilterType;
  onChange: (data: FilterType) => void;
}

export const AbnLookupFilters = ({ filters, onChange }: ActiveFilterProps): ReactElement => {
  const showFilterPopover = useRef(false);
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);

  const { control, watch, reset, handleSubmit, setValue } = useForm<FilterType>({
    defaultValues: filters,
  });

  const locationFilter = watch('location');

  const handleShowFilterPopover = useCallback((event: MouseEvent<HTMLElement>) => {
    setAnchorEl(event.currentTarget);
    showFilterPopover.current = true;
  }, []);

  const handleHideFilterPopover = useCallback(() => {
    setAnchorEl(null);
    showFilterPopover.current = false;
  }, []);

  const handleSubmitForm = useCallback(() => {
    handleSubmit(
      (data) => onChange(data),
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, onChange]);

  const handleClearFilter = useCallback(() => {
    reset();
    handleSubmitForm();
  }, [handleSubmitForm, reset]);

  const handleLocationChange = useCallback(
    (_: unknown, value: string) => {
      if (value === LocationFilter.State) {
        setValue('postcode', '');
      } else {
        setValue('state', 'All');
      }

      handleSubmitForm();
    },
    [handleSubmitForm, setValue]
  );

  return (
    <Stack id="ActiveFilter">
      <Button variant="text" color="inherit" onClick={handleShowFilterPopover}>
        <Stack direction="row" spacing={1} alignItems="center">
          <FilterList fontSize="small" />
          <Typography variant="small">3 Active Filters</Typography>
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
          <Stack direction="column" spacing={1} sx={{ p: 4, width: { xs: 300, sm: 400 } }}>
            <FieldWrapper
              fieldId="location"
              label={'Location Filter Method'}
              renderField={() => (
                <ToggleButtonField
                  control={control}
                  name={'location'}
                  id="ActiveFilterMethodSelect"
                  onChange={handleLocationChange}
                >
                  {LocationFilterOptions.map((option) => (
                    <ToggleButton key={option} value={option}>
                      {option}
                    </ToggleButton>
                  ))}
                </ToggleButtonField>
              )}
            />

            {locationFilter === LocationFilter.Postcode ? (
              <FieldWrapper
                fieldId="postcode"
                label={'Postcode'}
                renderField={(_, id) => (
                  <MaskedField
                    id={id}
                    control={control}
                    name={'postcode'}
                    onChange={handleSubmitForm}
                    format={'####'}
                    variant="outlined"
                  />
                )}
              />
            ) : (
              <FieldWrapper
                fieldId="state"
                label={'State'}
                renderField={(_, id) => (
                  <Controller
                    control={control}
                    name={'state'}
                    render={({ field: { ref, onChange, ...field } }) => (
                      <Select
                        id={id}
                        inputRef={ref}
                        {...field}
                        onChange={(e) => {
                          onChange(e);
                          handleSubmitForm();
                        }}
                      >
                        {StateFilterOptions.map((option) => (
                          <MenuItem value={option} key={option}>
                            {option}
                          </MenuItem>
                        ))}
                      </Select>
                    )}
                  />
                )}
              />
            )}

            <FieldWrapper
              fieldId="status"
              label={'Status'}
              renderField={(_, id) => (
                <ToggleButtonField control={control} name={'status'} id={id} onChange={handleSubmitForm}>
                  {StatusFilterOptions.map((option) => (
                    <ToggleButton key={option} value={option}>
                      {option}
                    </ToggleButton>
                  ))}
                </ToggleButtonField>
              )}
            />

            <Stack direction="row" justifyContent="space-between" alignItems="center" spacing={1}>
              <Button variant="light" onClick={handleClearFilter}>
                Clear Filters
              </Button>
            </Stack>
          </Stack>
        </FormControl>
      </Popover>
    </Stack>
  );
};
