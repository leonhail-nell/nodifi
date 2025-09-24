import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { KeyValue, LayoutGrid } from '@nodifi/ui';
import { useCallback } from 'react';
import { AssetsAndLiabilitiesTable } from './AssetsAndLiabilitiesTable.component';

type AssetsAndLiabilitiesIndexProps = {
  assetsAndLiabilities?: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData;
  onClickRow: (id: string, kindId: string) => void;
  onAddClick: () => void;
};

export const AssetsAndLiabilitiesIndex = ({
  assetsAndLiabilities,
  onClickRow,
  onAddClick,
}: AssetsAndLiabilitiesIndexProps) => {
  const handleOnClickRow = useCallback(
    (id: string, kindId: string) => {
      onClickRow(id, kindId);
    },
    [onClickRow]
  );

  return (
    <Stack spacing={2}>
      <Typography>
        Please add any assets and liabilities such as cash, property or vehicles you have so this can be included on
        your application.
      </Typography>

      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        <Stack direction={'row'} spacing={3} alignItems={'center'}>
          <KeyValue keyText={'Assets'} valueText={assetsAndLiabilities?.totals.assetValue?.currency} />
          <KeyValue keyText={'Borrowed'} valueText={assetsAndLiabilities?.totals.borrowed?.currency} />
          <KeyValue
            keyText={'Expense /mth'}
            keyProps={{ noWrap: true }}
            valueText={assetsAndLiabilities?.totals.monthlyExpense?.currency}
          />
        </Stack>

        <Stack alignItems={{ xs: 'flex-start', sm: 'flex-end' }} justifyContent={'center'}>
          <Button onClick={onAddClick} startIcon={<Add />} variant={'contained'}>
            Add
          </Button>
        </Stack>
      </LayoutGrid>

      <AssetsAndLiabilitiesTable assetsLiabilities={assetsAndLiabilities} onClickRow={handleOnClickRow} />
    </Stack>
  );
};
