import {
  BaseDrawer,
  GlassGuideCardProps,
  GlassGuideCardTable,
  GlassGuideCardVehicleDetails,
  GlassGuideVehicleSpecification,
  MaskedTextField,
} from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { maskitoNumberOptionsGenerator } from '@maskito/kit';
import { InfoOutlined } from '@mui/icons-material';
import { Box, Button, InputAdornment, Stack, Typography } from '@mui/material';
import { debounce } from 'lodash';
import { ChangeEvent } from 'react';
import noImage from '../../../../../public/assets/img/no-image.png';

export const GlassGuideCard = ({
  selectedVehicle,
  vehicleSpecification,
  actualKilometers,
  setActualKilometers,
  kilometerAdjustment,
  kilometerAdjustmentIsLoading,
  ...rest
}: GlassGuideCardProps) => {
  const [open, close, isOpen] = useModal(Modal.VehicleSpecificationDrawer);

  const debounceSetActualKilometers = debounce((kilometers: string) => setActualKilometers(kilometers), 500);

  return (
    <Stack display={'flex'} direction={'column'} {...rest}>
      <BaseDrawer
        open={isOpen}
        title={'Vehicle Specifications'}
        onClose={() => close()}
        primaryAction={{
          text: 'Close',
          onClick: () => close(),
        }}
      >
        <GlassGuideVehicleSpecification vehicleSpecification={vehicleSpecification} />
      </BaseDrawer>
      <Box
        overflow={'hidden'}
        component={'img'}
        src={`https://autoedgenet.com.au/Pictures/Auto/${selectedVehicle.nvic}.jpg`}
        height={'100%'}
        width={'100%'}
        borderRadius={2}
        sx={{ objectFit: 'cover', display: { xs: 'none', sm: 'block' } }}
        onError={({ currentTarget }) => {
          currentTarget.src = noImage;
          currentTarget.onerror = null;
        }}
      />
      <GlassGuideCardVehicleDetails
        selectedVehicle={selectedVehicle}
        vehicleSpec={vehicleSpecification}
        display={'flex'}
        direction={'row'}
        justifyContent={'space-between'}
        marginTop={1.5}
        marginBottom={3.5}
      />
      <Stack
        display={'flex'}
        direction={'row'}
        justifyContent={'space-between'}
        alignItems={'center'}
        marginBottom={1.5}
      >
        <Typography>Vehicle Kilometers</Typography>
        <MaskedTextField
          value={actualKilometers}
          size={'small'}
          onInput={(e: ChangeEvent<HTMLInputElement>) => debounceSetActualKilometers(e.target.value || '0')}
          InputProps={{
            endAdornment: <InputAdornment position="end">Kms</InputAdornment>,
            inputProps: {
              style: { textAlign: 'right' },
            },
          }}
          maskOptions={maskitoNumberOptionsGenerator({
            min: 0,
            max: 999999,
            precision: 0,
            thousandSeparator: ',',
          })}
        />
      </Stack>
      <Box>
        <GlassGuideCardTable
          autoDetails={selectedVehicle}
          kilometerAdjustment={kilometerAdjustment}
          loading={kilometerAdjustmentIsLoading}
        />
      </Box>
      <Stack display={'flex'} direction={'row-reverse'} justifyContent={'space-between'} marginY={1.5}>
        <Button variant={'outlined'} color={'secondary'} size={'small'} onClick={open} startIcon={<InfoOutlined />}>
          Full Details
        </Button>
      </Stack>
    </Stack>
  );
};
