import Search from '@mui/icons-material/Search';
import { Box, InputAdornment, List, ListItem, ListItemButton, TextField } from '@mui/material';
import { useMemo, useState } from 'react';

export const GlassGuideVehicleSelector = ({
  selectedVehicle,
  autoDetails,
  handleSelectVehicle,
}: {
  selectedVehicle: App.Data.GlassGuide.AutoDetailsData | null;
  handleSelectVehicle: (item: App.Data.GlassGuide.AutoDetailsData) => void;
  autoDetails?: App.Data.GlassGuide.AutoDetailsData[];
}) => {
  const [filter, setFilter] = useState('');

  const filteredItems = useMemo(
    () => autoDetails?.filter((item) => item.name.toLowerCase().includes(filter.toLowerCase())),
    [autoDetails, filter]
  );

  return (
    <>
      <Box
        sx={{
          border: '1px solid lightgray',
          padding: 1,
          borderTopLeftRadius: '4px',
          borderTopRightRadius: '4px',
        }}
      >
        <TextField
          fullWidth
          placeholder="Search"
          size={'small'}
          InputProps={{
            startAdornment: (
              <InputAdornment position={'start'}>
                <Search />
              </InputAdornment>
            ),
          }}
          onChange={(e) => setFilter(e.target.value)}
        />
      </Box>
      <Box
        height={300}
        borderLeft={'1px solid lightgray'}
        borderRight={'1px solid lightgray'}
        borderBottom={'1px solid lightgray'}
        overflow={'auto'}
        sx={{
          borderBottomLeftRadius: '4px',
          borderBottomRightRadius: '4px',
        }}
      >
        <List>
          {filteredItems?.length
            ? filteredItems.map((item) => (
                <ListItemButton
                  key={item.nvic}
                  selected={selectedVehicle?.nvic === item.nvic}
                  onClick={() => handleSelectVehicle(item)}
                >
                  {item.name}
                </ListItemButton>
              ))
            : filter.length > 0 && <ListItem>No results found</ListItem>}
        </List>
      </Box>
    </>
  );
};
