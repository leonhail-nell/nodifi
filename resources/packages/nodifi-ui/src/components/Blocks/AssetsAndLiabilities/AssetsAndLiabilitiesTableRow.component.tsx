import Filter2Outlined from '@mui/icons-material/Filter2Outlined';
import MonetizationOnOutlined from '@mui/icons-material/MonetizationOnOutlined';
import WarningIcon from '@mui/icons-material/Warning';
import { Stack, TableCell, TableRow, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { useMemo } from 'react';
import {
  assetKinds,
  borrowedKinds,
  ColumnConfig,
  KeyOfAssetsAndLiabilitiesTableColumnConfig,
  monthlyExpenseKinds,
  owingKinds,
} from '../../../constants';
import { itemExists } from '../../../utils';

type AssetsAndLiabilitiesTableRowProps = {
  onClick?: (row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData) => void;
  row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData;
  columns: Record<KeyOfAssetsAndLiabilitiesTableColumnConfig, Omit<ColumnConfig, 'name'>>;
  showOwners?: boolean;
};

export const AssetsAndLiabilitiesTableRow = ({
  onClick,
  row,
  columns,
  showOwners,
}: AssetsAndLiabilitiesTableRowProps) => {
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
          {row.isUnmappedLiability ? (
            <Stack direction={'row'} alignItems={'center'} spacing={1}>
              <WarningIcon fontSize={'small'} color={'warning'} />
              <Typography variant={'body2'} color={'warning'} noWrap>
                Unmapped {t(`kinds:${row.kind}`)}
              </Typography>
            </Stack>
          ) : (
            <Stack>
              <Typography variant={'body2'} noWrap textTransform={'capitalize'}>
                {row.details1}
              </Typography>
              <Typography variant={'small'} noWrap textTransform={'capitalize'}>
                {row.details2}
              </Typography>
              <Typography variant={'small'} fontWeight={600} noWrap textTransform={'capitalize'}>
                {row.details3}
              </Typography>
            </Stack>
          )}
        </TableCell>
        {showOwners && (
          <TableCell {...columns.Owners}>
            <Stack>
              {row.owners.map((owner) => (
                <Typography key={owner.id} noWrap>
                  {owner.name}
                </Typography>
              ))}
            </Stack>
          </TableCell>
        )}
        <TableCell {...columns.AssetValue}>
          <Typography>{itemExists(assetKinds, row.kind) && row.assetValue.currency}</Typography>
        </TableCell>
        <TableCell {...columns.Borrowed}>
          <Typography>{itemExists(borrowedKinds, row.kind) && row.borrowed.currency}</Typography>
        </TableCell>
        <TableCell {...columns.Owing}>
          <Typography>{itemExists(owingKinds, row.kind) && row.owing.currency}</Typography>
        </TableCell>
        <TableCell {...columns.Expenses}>
          <Typography>{itemExists(monthlyExpenseKinds, row.kind || '') && row.monthlyExpense.currency}</Typography>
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
            <Typography key={idx} noWrap color={'textSecondary'}>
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
