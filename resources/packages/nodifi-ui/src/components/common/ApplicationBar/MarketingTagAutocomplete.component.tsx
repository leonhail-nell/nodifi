import { Autocomplete, Box, CircularProgress, Stack, TextField, Typography } from '@mui/material';
import { ComponentProps, HTMLAttributes, SyntheticEvent, useCallback } from 'react';

interface CreateTagOption {
  inputValue: string;
  name: string;
  isCreateOption: true;
}

type TagOption = App.Crm.Data.Responses.MarketingTagData | CreateTagOption;

interface MarketingTagAutocompleteProps {
  options: App.Crm.Data.Responses.MarketingTagData[];
  existingTagNames: string[];
  isLoading: boolean;
  isDisabled: boolean;
  inputValue: string;
  onInputChange: (value: string) => void;
  onAddExistingTag: (tag: App.Crm.Data.Responses.MarketingTagData) => void;
  onAddNewTag: (tagName: string) => void;
}

export const MarketingTagAutocomplete = ({
  options,
  existingTagNames,
  isLoading,
  isDisabled,
  inputValue,
  onInputChange,
  onAddExistingTag,
  onAddNewTag,
}: MarketingTagAutocompleteProps) => {
  const isCreateOption = useCallback(
    (option: TagOption): option is CreateTagOption => 'isCreateOption' in option && option.isCreateOption === true,
    []
  );

  const getOptionKey = useCallback(
    (option: TagOption | string) => {
      if (typeof option === 'string') return option;
      if (isCreateOption(option)) return 'create-new-tag';
      return option.id;
    },
    [isCreateOption]
  );

  const getOptionLabel = useCallback(
    (option: TagOption | string) => {
      if (typeof option === 'string') return option;
      if (isCreateOption(option)) return option.inputValue;
      return option.name;
    },
    [isCreateOption]
  );

  const filterOptions = useCallback(
    (opts: TagOption[], params: { inputValue: string }) => {
      const trimmedInput = params.inputValue.trim();
      const filtered = opts.filter((option) => option.name.toLowerCase().includes(params.inputValue.toLowerCase()));
      const exactMatch = opts.some((option) => option.name.toLowerCase() === trimmedInput.toLowerCase());

      if (trimmedInput && !exactMatch && !existingTagNames.includes(trimmedInput.toLowerCase())) {
        filtered.push({
          inputValue: params.inputValue,
          name: `Add "${params.inputValue}"`,
          isCreateOption: true,
        });
      }

      return filtered;
    },
    [existingTagNames]
  );

  const renderOption = useCallback(
    (props: HTMLAttributes<HTMLLIElement> & { key: string }, option: TagOption) => {
      const { key, ...restProps } = props;

      if (isCreateOption(option)) {
        return (
          <Box component={'li'} key={key} {...restProps}>
            <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} sx={{ width: '100%' }}>
              <Typography component={'span'} noWrap sx={{ minWidth: 0, overflow: 'hidden', textOverflow: 'ellipsis' }}>
                Add {option.inputValue}
              </Typography>
              <Typography component={'span'} sx={{ color: 'info.main', whiteSpace: 'nowrap', ml: 0.5 }}>
                Shift + ⏎
              </Typography>
            </Stack>
          </Box>
        );
      }

      return (
        <Box component={'li'} key={key} {...restProps}>
          {option.name}
        </Box>
      );
    },
    [isCreateOption]
  );

  const handleInputChange = useCallback(
    (_: SyntheticEvent, value: string, reason: string) => {
      if (reason === 'reset' || reason === 'clear') {
        onInputChange('');
        return;
      }
      onInputChange(value);
    },
    [onInputChange]
  );

  const handleChange = useCallback(
    (e: SyntheticEvent, value: TagOption | string | null) => {
      // Handle Shift + Enter for creating new tag
      if (e.nativeEvent instanceof KeyboardEvent && e.nativeEvent.shiftKey) {
        onAddNewTag(inputValue);
        return;
      }

      if (value) {
        if (typeof value === 'string') {
          onAddNewTag(value);
        } else if (isCreateOption(value)) {
          onAddNewTag(value.inputValue);
        } else {
          onAddExistingTag(value);
        }
      }
    },
    [inputValue, isCreateOption, onAddExistingTag, onAddNewTag]
  );

  const renderInput = useCallback(
    (params: Parameters<Exclude<ComponentProps<typeof Autocomplete>['renderInput'], undefined>>[0]) => (
      <TextField
        {...params}
        placeholder={'Add tag'}
        slotProps={{
          input: {
            ...params.InputProps,
            endAdornment: (
              <>
                {isLoading || isDisabled ? <CircularProgress size={16} /> : null}
                {params.InputProps.endAdornment}
              </>
            ),
          },
        }}
      />
    ),
    [isLoading, isDisabled]
  );

  return (
    <Autocomplete<TagOption, false, false, true>
      options={options}
      getOptionKey={getOptionKey}
      getOptionLabel={getOptionLabel}
      filterOptions={filterOptions}
      renderOption={renderOption}
      freeSolo
      autoHighlight={false}
      blurOnSelect
      clearOnBlur
      sx={{ marginTop: 1 }}
      loading={isLoading}
      disabled={isDisabled}
      inputValue={inputValue}
      onInputChange={handleInputChange}
      onChange={handleChange}
      renderInput={renderInput}
    />
  );
};
