import { paths } from '@/routes/paths';
import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { KeyValue, LayoutGrid } from '@nodifi/ui';
import { Link, useNavigate } from 'react-router-dom';
import { AssetsAndLiabilitiesTable } from './AssetsAndLiabilitiesTable.component';

type AssetsAndLiabilitiesIndexProps = {
  applicationId: string;
  assetsAndLiabilities?: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexData;
};

export const AssetsAndLiabilitiesIndex = ({ applicationId, assetsAndLiabilities }: AssetsAndLiabilitiesIndexProps) => {
  const navigate = useNavigate();

  const handleOnClickRow = (id: string, kindId: string) => {
    navigate(paths.applications.application.individual.assetsAndLiabilities.edit.href(applicationId, id, kindId));
  };

  return (
    <Stack spacing={2}>
      <Typography>
        Please add any assets and liabilities such as cash, property or vehicles you have so this can be included on
        your application.
      </Typography>

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        <Stack direction={'row'} spacing={3} alignItems={'center'}>
          <KeyValue
            keyText={'Assets'}
            valueText={
              assetsAndLiabilities?.household?.totals.assetValue?.currency ??
              assetsAndLiabilities?.primary?.totals.assetValue?.currency
            }
          />
          <KeyValue
            keyText={'Borrowed'}
            valueText={
              assetsAndLiabilities?.household?.totals.borrowed?.currency ??
              assetsAndLiabilities?.primary?.totals.borrowed?.currency
            }
          />
          <KeyValue
            keyText={'Expense /mth'}
            keyProps={{ noWrap: true }}
            valueText={
              assetsAndLiabilities?.household?.totals.monthlyExpense?.currency ??
              assetsAndLiabilities?.primary?.totals.monthlyExpense?.currency
            }
          />
        </Stack>

        <Stack alignItems={{ xs: 'flex-start', sm: 'flex-end' }} justifyContent={'center'}>
          <Button
            to={paths.applications.application.individual.assetsAndLiabilities.create.href(applicationId)}
            startIcon={<Add />}
            variant={'contained'}
            component={Link}
          >
            Add
          </Button>
        </Stack>
      </LayoutGrid>

      <AssetsAndLiabilitiesTable
        assetsLiabilities={assetsAndLiabilities?.household ?? assetsAndLiabilities?.primary}
        onClickRow={handleOnClickRow}
      />
    </Stack>
  );
};
