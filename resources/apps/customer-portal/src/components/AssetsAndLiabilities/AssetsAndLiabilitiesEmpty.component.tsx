import { paths } from '@/routes/paths';
import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

type AssetsAndLiabilitiesEmptyProps = {
  applicationId: string;
};

export const AssetsAndLiabilitiesEmpty = ({ applicationId }: AssetsAndLiabilitiesEmptyProps) => {
  return (
    <Stack spacing={2} alignItems={'flex-start'} justifyContent={'center'}>
      <Typography variant={'h3'} color={'textSecondary'}>
        No Assets Added.
      </Typography>

      <Typography color={'textSecondary'}>
        Please add add any assets and liabilities such as cash, property or vehicles you have so this can be included on
        your application.
      </Typography>

      <Button
        to={paths.applications.application.individual.assetsAndLiabilities.create.href(applicationId)}
        startIcon={<Add />}
        variant={'contained'}
        component={Link}
      >
        Add
      </Button>
    </Stack>
  );
};
