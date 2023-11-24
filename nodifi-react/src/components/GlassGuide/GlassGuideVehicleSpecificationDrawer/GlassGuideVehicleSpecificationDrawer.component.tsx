import { KeyValue } from '@/components';
import { Close } from '@mui/icons-material';
import { Button, Drawer, Grid, IconButton, Stack, Typography } from '@mui/material';
import { startCase } from 'lodash';
import { Dispatch, SetStateAction } from 'react';

export const GlassGuideVehicleSpecificationDrawer = ({
  open,
  toggleDrawer,
  vehicleSpecification,
}: {
  open: boolean;
  toggleDrawer: Dispatch<SetStateAction<boolean>>;
  vehicleSpecification: App.Data.GlassGuide.AutoDetailsSpecificationData;
}) => {
  return (
    <Drawer anchor={'right'} open={open} ModalProps={{ onClose: () => toggleDrawer(!open) }}>
      <Stack maxWidth={600} maxHeight={'100vh'} direction={'column'}>
        <Stack
          display={'flex'}
          direction={'row'}
          paddingY={2}
          paddingX={3}
          justifyContent={'space-between'}
          alignItems={'center'}
          bgcolor={'white'}
          zIndex={2}
        >
          <Typography variant={'h3'} lineHeight={0}>
            Vehicle Specification
          </Typography>
          <IconButton onClick={() => toggleDrawer(!open)}>
            <Close />
          </IconButton>
        </Stack>
        <Grid container spacing={1.5} overflow={'auto'} padding={3} borderColor={(theme) => theme.palette.grey[300]}>
          {Object.entries(vehicleSpecification).map(([key, value]) => (
            <Grid key={key} item xs={12} sm={6}>
              <KeyValue keyText={startCase(key)} valueText={value} />
            </Grid>
          ))}
        </Grid>
        <Stack display={'flex'} paddingY={2} paddingX={3} flexDirection={'row-reverse'}>
          <Button variant={'outlined'} onClick={() => toggleDrawer(!open)}>
            Close
          </Button>
        </Stack>
      </Stack>
    </Drawer>
  );
};
