import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';

type AssetsAndLiabilitiesEmptyProps = {
  onAddAssetOrLiabilityClick: () => void;
};

export const AssetsAndLiabilitiesEmpty = ({ onAddAssetOrLiabilityClick }: AssetsAndLiabilitiesEmptyProps) => {
  return (
    <Stack spacing={2} alignItems={'flex-start'} justifyContent={'center'}>
      <Typography variant={'h3'} color={'textSecondary'}>
        No Assets Added.
      </Typography>

      <Typography color={'textSecondary'}>
        Please add add any assets and liabilities such as cash, property or vehicles you have so this can be included on
        your application.
      </Typography>

      <Button startIcon={<Add />} variant={'contained'} onClick={onAddAssetOrLiabilityClick}>
        Add
      </Button>
    </Stack>
  );
};
