import { AssetsAndLiabilitiesTableRow, Motion, StyledTableRow, TableRowCollapse } from '@/components';
import { ColumnConfig, KeyOfAssetsAndLiabilitiesTableColumnConfig } from '@/constants';
import { ExpandMoreOutlined } from '@mui/icons-material';
import { Chip, IconButton, Stack, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';

type AssetsAndLiabilitiesTableCategoryProps = {
  name: string;
  columns: Record<KeyOfAssetsAndLiabilitiesTableColumnConfig, Omit<ColumnConfig, 'name'>>;
  data: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexGroupedRowData;
  expanded: boolean;
  onClick?: (id: string) => void;
};

export const AssetsAndLiabilitiesTableCategory = ({
  name,
  columns,
  data,
  expanded,
  onClick,
}: AssetsAndLiabilitiesTableCategoryProps) => {
  return (
    <>
      <StyledTableRow onClick={() => onClick?.(name)}>
        <TableCell {...columns.Details}>
          <Stack flexDirection={'row'} alignItems={'center'} spacing={1}>
            <Typography variant={'body2'} textTransform={'capitalize'}>
              {name}
            </Typography>

            <Chip label={data.rows.length} size={'small'} variant={'light'} />
          </Stack>
        </TableCell>
        <TableCell {...columns.Owners}></TableCell>
        <TableCell {...columns.AssetValue}>{data.assetValue.currency}</TableCell>
        <TableCell {...columns.Borrowed}>{data.borrowed.currency}</TableCell>
        <TableCell {...columns.Owing}>{data.owing.currency}</TableCell>
        <TableCell {...columns.Expenses}>{data.monthlyExpense.currency}</TableCell>
        <TableCell {...columns.Actions} size={'small'}>
          <IconButton
            size={'small'}
            onClick={(e) => {
              e.stopPropagation();
              onClick?.(name);
            }}
          >
            <Motion key={name} type="rotate" animate={expanded}>
              <ExpandMoreOutlined fontSize={'small'} />
            </Motion>
          </IconButton>
        </TableCell>
      </StyledTableRow>

      <TableRowCollapse
        open={expanded}
        tableRowProps={{ sx: (theme) => ({ backgroundColor: theme.palette.grey[100] }) }}
        tableCellProps={{ colSpan: 7, padding: 'none' }}
      >
        <TableContainer>
          <Table
            sx={{
              tableLayout: 'fixed',
            }}
          >
            <TableBody
              sx={(theme) => ({
                '& tr': {
                  '.MuiTableCell-root': {
                    borderBottom: 'none',
                  },
                },
                '& tr:nth-of-type(2n)': {
                  '.MuiTableCell-root': {
                    borderBottom: '1px solid',
                    borderColor: theme.palette.divider,
                  },
                },
                '& tr:last-child': {
                  '.MuiTableCell-root': {
                    borderBottom: '1px solid',
                    borderColor: theme.palette.divider,
                  },
                },
              })}
            >
              {data.rows.map((row, idx) => (
                <AssetsAndLiabilitiesTableRow key={idx} row={row} columns={columns} />
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </TableRowCollapse>
    </>
  );
};
