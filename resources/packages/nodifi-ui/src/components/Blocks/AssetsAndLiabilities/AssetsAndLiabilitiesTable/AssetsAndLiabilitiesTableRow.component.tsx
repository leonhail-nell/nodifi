import { ColumnConfig, KeyOfAssetsAndLiabilitiesTableColumnConfig } from '@/constants';
import { Filter2Outlined, MonetizationOnOutlined } from '@mui/icons-material';
import { Stack, TableCell, TableRow, Tooltip, Typography } from '@mui/material';
import { useMemo } from 'react';

type AssetsAndLiabilitiesTableRowProps = {
  onClick?: (row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData) => void;
  row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData;
  columns: Record<KeyOfAssetsAndLiabilitiesTableColumnConfig, Omit<ColumnConfig, 'name'>>;
};

export const AssetsAndLiabilitiesTableRow = ({ onClick, row, columns }: AssetsAndLiabilitiesTableRowProps) => {
  const showSplitsRow = useMemo(() => row.splits.length > 0, [row.splits]);

  return (
    <>
      <TableRow
        sx={{
          paddingBottom: 0.5,
          ...(showSplitsRow && {
            '.MuiTableCell-root': {
              borderBottom: 'none',
            },
          }),
        }}
        onClick={() => onClick?.(row)}
      >
        <TableCell {...columns.Details}>
          <Stack>
            <Typography variant={'body2'} noWrap textTransform={'capitalize'}>
              {row.details1}
            </Typography>
            <Typography variant={'small'} noWrap textTransform={'capitalize'}>
              {row.details2}
            </Typography>
            <Typography variant={'body2'} noWrap textTransform={'capitalize'}>
              {row.details3}
            </Typography>
          </Stack>
        </TableCell>
        <TableCell {...columns.Owners}>
          <Stack>
            {row.owners.map((owner) => (
              <Typography key={owner.id} noWrap>
                {owner.name}
              </Typography>
            ))}
          </Stack>
        </TableCell>
        <TableCell {...columns.AssetValue}>
          <Typography>{row.assetValue.currency}</Typography>
        </TableCell>
        <TableCell {...columns.Borrowed}>
          <Typography>{row.borrowed.currency}</Typography>
        </TableCell>
        <TableCell {...columns.Owing}>
          <Typography>{row.owing.currency}</Typography>
        </TableCell>
        <TableCell {...columns.Expenses}>
          <Typography>{row.monthlyExpense.currency}</Typography>
        </TableCell>
        <TableCell {...columns.Actions} size={'small'}>
          {row.toBePaidOut && (
            <Tooltip title={'To Be Paid Out'}>
              <MonetizationOnOutlined fontSize={'small'} color={'success'} />
            </Tooltip>
          )}
        </TableCell>
      </TableRow>

      {showSplitsRow && <SplitsRow row={row} columns={columns} />}
    </>
  );
};

type SplitsRowProps = {
  row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData;
  columns: Record<KeyOfAssetsAndLiabilitiesTableColumnConfig, Omit<ColumnConfig, 'name'>>;
};

export const SplitsRow = ({ row, columns }: SplitsRowProps) => {
  return (
    <TableRow
      sx={{
        paddingBottom: 0.5,
        '& .MuiTableCell-root': {
          paddingTop: '0px !important',
        },
      }}
    >
      <TableCell {...columns.Details}>
        <Stack direction={'row'} spacing={1} alignItems={'center'} flexWrap={'wrap'}>
          <Filter2Outlined fontSize={'small'} color={'info'} />

          <Typography color={'info.main'}>Splits</Typography>
        </Stack>
      </TableCell>
      <TableCell {...columns.Owners}>
        <Stack>
          {row.splits.map((split, idx) => (
            <Typography key={idx} noWrap>
              {split.lender}
            </Typography>
          ))}
        </Stack>
      </TableCell>
      <TableCell {...columns.AssetValue}></TableCell>
      <TableCell {...columns.Borrowed}>
        <Stack>
          {row.splits.map((split, idx) => (
            <Typography key={idx} noWrap variant={'small'}>
              {split.borrowed.currency}
            </Typography>
          ))}
        </Stack>
      </TableCell>
      <TableCell {...columns.Owing}>
        <Stack>
          {row.splits.map((split, idx) => (
            <Typography key={idx} noWrap variant={'small'}>
              {split.owing.currency}
            </Typography>
          ))}
        </Stack>
      </TableCell>
      <TableCell {...columns.Expenses}>
        <Stack>
          {row.splits.map((split, idx) => (
            <Typography key={idx} noWrap variant={'small'}>
              {split.monthlyExpense.currency}
            </Typography>
          ))}
        </Stack>
      </TableCell>
      <TableCell {...columns.Actions} size={'small'}></TableCell>
    </TableRow>
  );
};
