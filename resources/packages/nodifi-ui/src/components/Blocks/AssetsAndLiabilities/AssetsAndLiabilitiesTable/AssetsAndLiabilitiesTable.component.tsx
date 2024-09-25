import { AssetsAndLiabilitiesTableCategory, KeyValue, StyledTableRow } from '@/components';
import { AssetsAndLiabilitiesTableColumnConfig, AssetsAndLiabilitiesTableSections } from '@/constants';
import { UnfoldMore } from '@mui/icons-material';
import {
  Button,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableFooter,
  TableHead,
  Typography,
} from '@mui/material';
import { useCallback, useMemo, useState } from 'react';

type AssetsAndLiabilitiesTableProps = {
  data: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData;
  onClickRow?: (id: string, kindId: string) => void;
  showHeaderTotals?: boolean;
};

export const AssetsAndLiabilitiesTable = ({
  data,
  onClickRow = () => {},
  showHeaderTotals = false,
}: AssetsAndLiabilitiesTableProps) => {
  const sections = useMemo(
    () => [
      { name: AssetsAndLiabilitiesTableSections.Property, data: data.property },
      { name: AssetsAndLiabilitiesTableSections.Vehicles, data: data.vehicles },
      { name: AssetsAndLiabilitiesTableSections.CashInBank, data: data.cashInBank },
      { name: AssetsAndLiabilitiesTableSections.OtherInvestments, data: data.otherInvestments },
      { name: AssetsAndLiabilitiesTableSections.CardsAndCredit, data: data.cardsAndCredit },
      { name: AssetsAndLiabilitiesTableSections.OtherLoans, data: data.otherLoans },
      { name: AssetsAndLiabilitiesTableSections.OtherLiabilities, data: data.otherLiabilities },
      { name: AssetsAndLiabilitiesTableSections.HomeContents, data: data.homeContents },
    ],
    [data]
  );

  const [expanded, setExpanded] = useState<string[]>([]);

  const allExpanded = useMemo(() => sections.every((section) => expanded.includes(section.name)), [sections, expanded]);

  const toggleExpanded = useCallback((id: string) => {
    setExpanded((prev) => (prev.includes(id) ? prev.filter((i) => i !== id) : [...prev, id]));
  }, []);

  const expandAll = useCallback(() => {
    setExpanded(sections.map((section) => section.name));
  }, [sections]);

  const handleExpandCollapse = useCallback(() => {
    if (allExpanded) {
      return setExpanded([]);
    }

    expandAll();
  }, [allExpanded, expandAll]);

  const handleClickRow = (row: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexRowData) => {
    if (!row.id || !row.kind) return;

    onClickRow(row.id, row.kind);
  };

  return (
    <Stack spacing={1} flex={1} marginTop={1}>
      <Stack spacing={1} direction={'row'} justifyContent={showHeaderTotals ? 'space-between' : 'flex-end'}>
        {showHeaderTotals && (
          <Stack direction={'row'} spacing={6}>
            <KeyValue keyText={'Assets'} valueText={data.totals.assetValue.currency} />
            <KeyValue keyText={'Borrowed'} valueText={data.totals.borrowed.currency} />
            <KeyValue keyText={'Owning'} valueText={data.totals.owing.currency} />
            <KeyValue keyText={'Monthly Expenses'} valueText={data.totals.monthlyExpense.currency} />
          </Stack>
        )}
        <Button variant={'text'} startIcon={<UnfoldMore />} onClick={handleExpandCollapse}>
          {allExpanded ? 'Collapse All' : 'Expand All'}
        </Button>
      </Stack>

      <TableContainer>
        <Table sx={{ tableLayout: 'fixed' }}>
          <TableHead>
            <StyledTableRow noCursor>
              {Object.values(AssetsAndLiabilitiesTableColumnConfig).map((column, key) => (
                <TableCell key={key} {...column}>
                  <Typography variant={'body2'}>{column.name}</Typography>
                </TableCell>
              ))}
            </StyledTableRow>
          </TableHead>

          <TableBody>
            {sections.map(
              (section) =>
                section.data.rows.length > 0 && (
                  <AssetsAndLiabilitiesTableCategory
                    key={section.name}
                    name={section.name}
                    columns={AssetsAndLiabilitiesTableColumnConfig}
                    data={section.data}
                    expanded={expanded.includes(section.name)}
                    onClick={() => toggleExpanded(section.name)}
                    onClickRow={handleClickRow}
                  />
                )
            )}
          </TableBody>

          <TableFooter>
            <StyledTableRow noCursor>
              <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Details}>Total</TableCell>
              <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Owners}></TableCell>
              <TableCell {...AssetsAndLiabilitiesTableColumnConfig.AssetValue}>
                {data.totals.assetValue.currency}
              </TableCell>
              <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Borrowed}>{data.totals.borrowed.currency}</TableCell>
              <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Owing}>{data.totals.owing.currency}</TableCell>
              <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Expenses}></TableCell>
              <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Actions}></TableCell>
            </StyledTableRow>
          </TableFooter>
        </Table>
      </TableContainer>
    </Stack>
  );
};
