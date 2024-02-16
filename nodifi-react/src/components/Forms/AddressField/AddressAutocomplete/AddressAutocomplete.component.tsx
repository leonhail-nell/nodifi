import { useAddressAutocomplete, useAddressDetails, useDebounce } from '@/hooks';
import { Search } from '@mui/icons-material';
import { Autocomplete, Box, InputAdornment, Paper, Stack, TextField } from '@mui/material';
import { HTMLAttributes, SyntheticEvent, useCallback, useState } from 'react';
import googleLogo from '../../../../../../public/assets/img/powered_by_google.png';

interface AddressAutocompleteProps {
  currentSelection: App.Google.Data.SimpleAddress | undefined;
  addressUpdate: (address: App.Google.Data.AutocompleteAddress | undefined) => void;
}

export const AddressAutocomplete = ({ currentSelection, addressUpdate }: AddressAutocompleteProps) => {
  const [inputValue, setInputValue] = useState('');
  const [selectedPlaceId, setSelectedPlaceId] = useState('');

  const debounceFilter = useDebounce(inputValue, 400);
  const { data: predictions, isFetching } = useAddressAutocomplete(debounceFilter);
  const { data: selectedDetails, isFetched } = useAddressDetails(selectedPlaceId);

  const handleInputChange = useCallback(
    (_event: SyntheticEvent<Element, Event>, newInputValue: string) => {
      if (predictions && newInputValue && _event && (_event.type === 'keydown' || _event.type === 'click')) {
        setSelectedPlaceId(predictions.find((address) => (address.description = newInputValue))?.placeId ?? '');
        if (isFetched) {
          addressUpdate(selectedDetails);
        }
      } else if (_event && _event.type === 'blur') {
        addressUpdate(undefined);
        setInputValue(newInputValue);
      } else {
        setInputValue(newInputValue);
      }
    },
    [predictions, setInputValue, setSelectedPlaceId, selectedDetails, isFetched, addressUpdate]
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
      filterOptions={(x) => x}
      isOptionEqualToValue={(option, value) => option.placeId === value.placeId}
      loading={isFetching}
      autoComplete
      filterSelectedOptions
      options={predictions ?? []}
      noOptionsText={'No address found'}
      onInputChange={(_event, newInputValue) => handleInputChange(_event, newInputValue)}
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
