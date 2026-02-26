import Search from '@mui/icons-material/Search';
import { Box, InputAdornment, List, ListItem, ListItemButton, TextField } from '@mui/material';
import { useMemo, useState } from 'react';

export const AutograbVehicleSelector = ({
  selectedVehicleId,
  vehicles,
  handleSelectVehicle,
}: {
  selectedVehicleId: string | null;
  handleSelectVehicle: (vehicle: App.Autograb.Data.VehicleData) => void;
  vehicles?: App.Autograb.Data.VehicleData[];
}) => {
  const [filter, setFilter] = useState('');

  const filteredItems = useMemo(
    () => vehicles?.filter((vehicle) => vehicle.title.toLowerCase().includes(filter.toLowerCase())),
    [vehicles, filter]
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
            ? filteredItems.map((vehicle) => (
                <ListItemButton
                  key={vehicle.id}
                  selected={selectedVehicleId === vehicle.id}
                  onClick={() => handleSelectVehicle(vehicle)}
                >
                  {vehicle.modelYear ? `${vehicle.title} (${vehicle.modelYear})` : vehicle.title}
                </ListItemButton>
              ))
            : filter.length > 0 && <ListItem>No results found</ListItem>}
        </List>
      </Box>
    </>
  );
};
