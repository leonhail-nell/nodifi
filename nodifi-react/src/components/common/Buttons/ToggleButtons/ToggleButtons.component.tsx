import { ToggleButtonsProps } from '@/components';
import { Box, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { useCallback, useEffect, useState } from 'react';

export const ToggleButtons = ({ label, items, onChanged, ...rest }: ToggleButtonsProps) => {
  const [value, setValue] = useState<string>();

  const handleChange = useCallback(
    (value: string) => {
      setValue(value);
      onChanged(value);
    },
    [onChanged]
  );

  useEffect(() => {
    setValue(rest.value);
  }, [rest.value]);

  return (
    <Box sx={{ mb: 1 }}>
      <Typography sx={{ fontWeight: 600, fontSize: '14px', mb: '2px' }}>{label}</Typography>
      <ToggleButtonGroup
        {...(rest as typeof ToggleButtonGroup)}
        data-cy="button-selection"
        exclusive
        fullWidth
        onChange={(_, value) => handleChange(value)}
        value={value}
        sx={(theme) => ({
          '& .MuiButtonBase-root': {
            height: '38px',
            borderRadius: '6px',
          },
          '& .css-gczcq2-MuiButtonBase-root-MuiToggleButton-root.Mui-selected': {
            backgroundColor: theme.palette.primary.main,
            fontWeight: 700,
            fontSize: '14px',
            '&> .MuiTypography-root': {
              color: 'white',
            },
          },
        })}
      >
        {items &&
          items.map((item) => (
            <ToggleButton sx={{ textTransform: 'none' }} key={item.id} value={item.value}>
              <Typography>{item.value}</Typography>
            </ToggleButton>
          ))}
      </ToggleButtonGroup>
    </Box>
  );
};
