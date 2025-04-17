import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
import { Chip, IconButton, Stack, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import {
  AssetsAndLiabilitiesTableSections,
  ColumnConfig,
  KeyOfAssetsAndLiabilitiesTableColumnConfig,
  TypeOfAssetsAndLiabilitiesTableSections,
} from '../../../constants';
import { itemExists } from '../../../utils';
import { Motion } from '../../common/Motion';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';
import { TableRowCollapse } from '../../Tables/TableRowCollapse.component';
import { AssetsAndLiabilitiesTableRow } from './AssetsAndLiabilitiesTableRow.component';

type AssetsAndLiabilitiesTableCategoryProps = {
  name: TypeOfAssetsAndLiabilitiesTableSections;
  columns: Record<KeyOfAssetsAndLiabilitiesTableColumnConfig, Omit<ColumnConfig, 'name'>>;
  data: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexGroupedRowData;
  expanded: boolean;
  showOwners?: boolean;
  onClick?: (id: string) => void;
  onClickRow?: (row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData) => void;
};

export const AssetsAndLiabilitiesTableCategory = ({
  name,
  columns,
  data,
  expanded,
  showOwners,
  onClick,
  onClickRow,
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

            {data.hasUnmappedLiability && (
              <Chip label={'Unmapped Liabilities'} size={'small'} color={'warning'} variant={'light'} />
            )}
          </Stack>
        </TableCell>
        {showOwners && <TableCell {...columns.Owners}></TableCell>}
        <TableCell {...columns.AssetValue}>
          {itemExists(
            [
              AssetsAndLiabilitiesTableSections.Property,
              AssetsAndLiabilitiesTableSections.Vehicles,
              AssetsAndLiabilitiesTableSections.CashInBank,
              AssetsAndLiabilitiesTableSections.OtherInvestments,
              AssetsAndLiabilitiesTableSections.HomeContents,
            ],
            name
          ) && data.assetValue.currency}
        </TableCell>
        <TableCell {...columns.Borrowed}>
          {itemExists(
            [
              AssetsAndLiabilitiesTableSections.Property,
              AssetsAndLiabilitiesTableSections.Vehicles,
              AssetsAndLiabilitiesTableSections.OtherInvestments,
              AssetsAndLiabilitiesTableSections.CardsAndCredit,
              AssetsAndLiabilitiesTableSections.OtherLoans,
              AssetsAndLiabilitiesTableSections.OtherLiabilities,
            ],
            name
          ) && data.borrowed.currency}
        </TableCell>
        <TableCell {...columns.Owing}>
          {itemExists(
            [
              AssetsAndLiabilitiesTableSections.Property,
              AssetsAndLiabilitiesTableSections.Vehicles,
              AssetsAndLiabilitiesTableSections.OtherInvestments,
              AssetsAndLiabilitiesTableSections.CardsAndCredit,
              AssetsAndLiabilitiesTableSections.OtherLoans,
              AssetsAndLiabilitiesTableSections.OtherLiabilities,
            ],
            name
          ) && data.owing.currency}
        </TableCell>
        <TableCell {...columns.Expenses}>
          {itemExists(
            [
              AssetsAndLiabilitiesTableSections.Property,
              AssetsAndLiabilitiesTableSections.Vehicles,
              AssetsAndLiabilitiesTableSections.OtherInvestments,
              AssetsAndLiabilitiesTableSections.CardsAndCredit,
              AssetsAndLiabilitiesTableSections.OtherLoans,
              AssetsAndLiabilitiesTableSections.OtherLiabilities,
            ],
            name
          ) && data.monthlyExpense.currency}
        </TableCell>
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
        tableCellProps={{ colSpan: showOwners ? 7 : 6, padding: 'none' }}
      >
        <TableContainer>
          <Table
            sx={{
              tableLayout: 'fixed',
            }}
          >
            <TableBody>
              {data.rows.map((row, idx) => (
                <AssetsAndLiabilitiesTableRow
                  key={idx}
                  row={row}
                  columns={columns}
                  onClick={onClickRow}
                  showOwners={showOwners}
                />
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </TableRowCollapse>
    </>
  );
};
