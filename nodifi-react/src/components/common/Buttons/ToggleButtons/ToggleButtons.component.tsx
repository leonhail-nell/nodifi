import { ToggleButtonsProps } from '@/components';
import { FilterMethod } from '@/types';
import { Stack, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { useEffect, useState } from 'react';

export const ToggleButtons = ({ label, items, ...rest }: ToggleButtonsProps) => {
  const [value, setValue] = useState<FilterMethod>();

  // const handleChange = useCallback(
  //   (value: FilterMethod) => {
  //     setValue(value);
  //     onChanged(value);
  //   },
  //   [onChanged]
  // );

  useEffect(() => {
    setValue(rest.value);
  }, [rest.value]);

  return (
    <Stack spacing={1}>
      <Typography variant="body1">{label}</Typography>
      <ToggleButtonGroup
        data-cy="button-selection"
        exclusive
        fullWidth
        value={value}
        sx={(theme) => ({
          '& .MuiButtonBase-root': {},
          '& .Mui-selected': {
            backgroundColor: theme.palette.primary.main,
            '& .MuiTypography-root': {
              color: theme.palette.primary.contrastText,
            },
          },
        })}
        {...rest}
      >
        {items &&
          items.map((item) => (
            <ToggleButton sx={{ textTransform: 'none' }} key={item.id} value={item.value}>
              <Typography>{item.value}</Typography>
            </ToggleButton>
          ))}
      </ToggleButtonGroup>
    </Stack>
  );
};
