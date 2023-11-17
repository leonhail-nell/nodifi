import { LenderResourcesSearchProps } from '@/pages/BrokerHub/types';
import { Search } from '@mui/icons-material';
import { Box, InputAdornment, TextField, Typography } from '@mui/material';
import { SyntheticEvent, useCallback, useState } from 'react';

export const LenderResourcesSearch = ({ onChange, resultCount, sx }: LenderResourcesSearchProps) => {
  const [searchTerm, setSearchTerm] = useState('');

  const handleChange = useCallback(
    (e: SyntheticEvent) => {
      const target = e.target as HTMLInputElement;
      setSearchTerm(target.value);
      onChange(target.value);
    },
    [onChange]
  );

  return (
    <TextField
      hiddenLabel
      defaultValue={searchTerm}
      variant="filled"
      fullWidth
      onChange={handleChange}
      sx={{
        color: 'divider',
        ...sx,
      }}
      InputProps={{
        startAdornment: (
          <InputAdornment position="start">
            <Search />
          </InputAdornment>
        ),
        endAdornment: (
          <Box>
            <Typography fontSize={12} sx={(theme) => ({ color: theme.palette.grey[400] })} noWrap>
              {resultCount} {resultCount === 1 ? 'Result' : 'Results'}
            </Typography>
          </Box>
        ),
        placeholder: 'Search',
        sx: (theme) => ({ bgcolor: 'transparent', borderColor: theme.palette.grey[700] }),
      }}
    />
  );
};
