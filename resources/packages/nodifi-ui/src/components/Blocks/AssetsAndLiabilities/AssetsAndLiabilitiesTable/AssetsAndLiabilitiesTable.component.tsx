import { AssetsAndLiabilitiesTableCategory, StyledTableRow } from '@/components';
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
import { useNavigate } from 'react-router-dom';

type AssetsAndLiabilitiesTableProps = {
  data: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData;
};

export const AssetsAndLiabilitiesTable = ({ data }: AssetsAndLiabilitiesTableProps) => {
  const navigate = useNavigate();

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
    navigate(`../household/${row.id}/${row.kind}/edit`);
  };

  return (
    <Stack spacing={1} flex={1} marginTop={1}>
      <Stack spacing={1} direction={'row'} justifyContent={'flex-end'}>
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
