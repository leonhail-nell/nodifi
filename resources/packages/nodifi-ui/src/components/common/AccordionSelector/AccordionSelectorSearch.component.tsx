import Search from '@mui/icons-material/Search';
import { Box, InputAdornment, TextField } from '@mui/material';
import { ChangeEvent } from 'react';

export const AccordionSelectorSearch = ({
  onChange,
}: {
  onChange: (e: ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => void;
}) => {
  return (
    <Box marginBottom={3}>
      <TextField
        onChange={onChange}
        variant="standard"
        fullWidth
        sx={(theme) => ({
          '& .MuiInputBase-root:before': {
            borderBottomColor: theme.palette.grey[300],
            borderBottomWidth: 1,
            borderBottomStyle: 'solid',
          },
        })}
        placeholder="Search"
        InputProps={{
          startAdornment: (
            <InputAdornment position="start" sx={{ marginLeft: 1 }}>
              <Search />
            </InputAdornment>
          ),
        }}
      />
    </Box>
  );
};
