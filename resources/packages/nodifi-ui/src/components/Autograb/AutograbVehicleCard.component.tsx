import ImageOutlined from '@mui/icons-material/ImageOutlined';
import InfoOutlined from '@mui/icons-material/InfoOutlined';
import { Box, Button, InputAdornment, Stack, Typography } from '@mui/material';
import { debounce } from 'lodash';
import { ComponentPropsWithoutRef, Dispatch, SetStateAction } from 'react';
import { useForm } from 'react-hook-form';
import { Modal } from '../../constants';
import { useModal } from '../../hooks';
import { useAutograbVehiclePhoto } from '../../hooks/Autograb/useAutograbVehiclePhoto';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { MaskedNumberField } from '../Forms/MaskedNumberField.component';
import { AutograbValuationTable } from './AutograbValuationTable.component';
import { AutograbVehicleSpecification } from './AutograbVehicleSpecification.component';

interface AutograbVehicleCardProps extends ComponentPropsWithoutRef<typeof Stack> {
  vehicle: App.Autograb.Data.VehicleData;
  valuation?: App.Autograb.Data.ValuationPredictionData;
  baseValuation?: App.Autograb.Data.ValuationPredictionData;
  valuationIsLoading?: boolean;
  actualKilometers: string;
  setActualKilometers: Dispatch<SetStateAction<string>>;
}

const formatCurrency = (value: number | null): string => {
  if (value === null) return '-';
  return new Intl.NumberFormat('en-AU', { style: 'currency', currency: 'AUD' }).format(value);
};

export const AutograbVehicleCard = ({
  vehicle,
  valuation,
  baseValuation,
  valuationIsLoading,
  actualKilometers,
  setActualKilometers,
  ...rest
}: AutograbVehicleCardProps) => {
  const [open, close, isOpen] = useModal(Modal.VehicleSpecificationDrawer);
  const { data: photo, isLoading: photoIsLoading } = useAutograbVehiclePhoto(vehicle.id);
  const { control } = useForm<{ actualKilometers: string }>({
    values: { actualKilometers },
  });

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
        <AutograbVehicleSpecification vehicle={vehicle} />
      </BaseDrawer>
      <Box
        marginBottom={2}
        borderRadius={2}
        overflow={'hidden'}
        minHeight={320}
        display={'flex'}
        alignItems={'center'}
        justifyContent={'center'}
        flexDirection={'column'}
        bgcolor={photoIsLoading || !photo?.url ? 'lightGray' : 'transparent'}
        sx={{ display: { xs: 'none', sm: 'flex' } }}
      >
        {!photoIsLoading && photo?.url && (
          <Box
            component="img"
            src={photo.url}
            alt={`${vehicle.year} ${vehicle.make} ${vehicle.model}`}
            sx={{
              width: '100%',
              height: '100%',
              objectFit: 'contain',
              maxHeight: 320,
            }}
          />
        )}
        {!photoIsLoading && !photo?.url && (
          <>
            <ImageOutlined sx={{ fontSize: 48, color: 'text.disabled', marginBottom: 1 }} />
            <Typography variant="body2" color="text.disabled">
              IMAGE NOT AVAILABLE
            </Typography>
          </>
        )}
      </Box>
      <LayoutGrid container spacing={1.5} breakPoints={{ xs: 6 }}>
        <KeyValue keyText={'AGID'} valueText={vehicle.id} />
        <KeyValue keyText={'RRP'} valueText={formatCurrency(valuation?.rrp ?? null)} />
      </LayoutGrid>
      <Stack
        display={'flex'}
        direction={'row'}
        justifyContent={'space-between'}
        alignItems={'center'}
        marginTop={3}
        marginBottom={1.5}
      >
        <Typography>Vehicle Kilometres</Typography>
        <MaskedNumberField
          control={control}
          name={'actualKilometers'}
          size={'small'}
          onChange={(e) => debounceSetActualKilometers(e.target.value || '0')}
          InputProps={{
            endAdornment: <InputAdornment position="end">Kms</InputAdornment>,
            inputProps: {
              style: { textAlign: 'right' },
            },
          }}
          maxValue={999999}
        />
      </Stack>
      <Box>
        <AutograbValuationTable valuation={valuation} baseValuation={baseValuation} loading={valuationIsLoading} />
      </Box>
      <Stack display={'flex'} direction={'row-reverse'} justifyContent={'space-between'} marginY={1.5}>
        <Button variant={'outlined'} color={'secondary'} size={'small'} onClick={open} startIcon={<InfoOutlined />}>
          Full Details
        </Button>
      </Stack>
    </Stack>
  );
};
