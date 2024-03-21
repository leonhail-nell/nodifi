import { useAddressAutocomplete, useAddressDetails, useDebounce } from '@/hooks';
import { Search } from '@mui/icons-material';
import { Autocomplete, Box, InputAdornment, Paper, Stack, TextField } from '@mui/material';
import { HTMLAttributes, SyntheticEvent, useCallback, useState } from 'react';
import googleLogo from '../../../../../../public/assets/img/powered_by_google.png';

interface AddressAutocompleteProps {
  currentSelection: App.Google.Data.SimpleAddress | null;
  addressUpdate: (address: App.Google.Data.AutocompleteAddress | undefined) => void;
}

export const AddressAutocomplete = ({ addressUpdate, currentSelection }: AddressAutocompleteProps) => {
  const [inputValue, setInputValue] = useState('');

  const debounceFilter = useDebounce(inputValue, 400);
  const { data: predictions, isFetching } = useAddressAutocomplete(debounceFilter);
  const addressRefresh = useAddressDetails(addressUpdate);

  const handleChange = useCallback(
    (_event: SyntheticEvent<Element, Event>, newValue: App.Google.Data.SimpleAddress | null) => {
      if (newValue?.placeId) {
        addressRefresh.mutate(newValue.placeId);
      } else {
        addressUpdate(undefined);
      }
    },
    [addressRefresh, addressUpdate]
  );

  const poweredByGoogle = useCallback((props: HTMLAttributes<HTMLElement>) => {
    return (
      <Paper>
        {props.children}
        <Stack alignItems={'flex-end'}>
          <Box
            component={'img'}
            src={googleLogo}
            alt={'Google Logo'}
            loading={'lazy'}
            sx={{ maxHeight: 20, margin: 1 }}
          />
        </Stack>
      </Paper>
    );
  }, []);

  return (
    <Autocomplete
      value={currentSelection}
      PaperComponent={poweredByGoogle}
      getOptionLabel={(option) => option.description}
      isOptionEqualToValue={(option, value) => option.placeId === value.placeId}
      loading={isFetching}
      autoComplete
      includeInputInList
      filterSelectedOptions
      options={currentSelection ? [currentSelection, ...(predictions ?? [])] : predictions ?? []}
      noOptionsText={'No address found'}
      onChange={(_event, newValue: App.Google.Data.SimpleAddress | null) => handleChange(_event, newValue)}
      onInputChange={(_event, newInputValue) => setInputValue(newInputValue)}
      renderInput={(params) => {
        return (
          <TextField
            {...params}
            fullWidth
            placeholder={'Find Address'}
            InputProps={{
              ...params.InputProps,
              startAdornment: (
                <>
                  <InputAdornment position={'start'}>
                    <Search />
                  </InputAdornment>
                  {params.InputProps.startAdornment}
                </>
              ),
            }}
          />
        );
      }}
    />
  );
};
