import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
import {
  Autocomplete,
  Stack,
  styled,
  Table,
  TableBody,
  TableCell,
  tableCellClasses,
  TableContainer,
  TableHead,
  TableRow,
  TextField,
  Typography,
} from '@mui/material';
import {
  CalculatorsEnumsFinancialScorecardImportCategory,
  TypeOfCalculatorsEnumsFinancialScorecardImportCategory,
} from '@nodifi/types';
import { formatCurrency } from '@nodifi/utils';
import { Fragment, useCallback, useState } from 'react';
import { Motion, TableRowCollapse } from '../../components/';

interface FinancialScorecardMappingTableProps {
  year: App.Calculators.FinancialScorecards.Data.Responses.ImportFinancialScorecardYearData;
  onUpdateMapping: (
    id: string,
    scorecardCategory: TypeOfCalculatorsEnumsFinancialScorecardImportCategory | null
  ) => void;
}

const StyledSubCategoryTableCell = styled(TableCell)(() => ({
  [`&.${tableCellClasses.body}`]: {
    paddingTop: 8,
    paddingBottom: 8,
  },
}));

const StyledValueTableCell = styled(TableCell)(() => ({
  [`&.${tableCellClasses.body}`]: {
    paddingTop: 8,
    paddingBottom: 8,
  },
}));

export const FinancialScorecardMappingTable = ({ year, onUpdateMapping }: FinancialScorecardMappingTableProps) => {
  const [collapsed, setCollapsed] = useState<string[]>([]);
  const toggleCollapsed = useCallback((id: string) => {
    setCollapsed((prev) => (prev.includes(id) ? prev.filter((i) => i !== id) : [...prev, id]));
  }, []);

  // Handles the recursive structure of the table.
  const renderCategories = useCallback(
    (
      categories: App.Calculators.FinancialScorecards.Data.Responses.ImportFinancialScorecardCategoryData[],
      parentKey: string,
      depth: number = 0
    ) => {
      return categories.map((category, index) => {
        const key = `${parentKey}-${category.title}`;
        const isExpanded = depth > 0 || !collapsed.includes(key);

        return (
          <Fragment key={`${key}-${index}`}>
            {depth === 0 ? (
              <TableRow
                onClick={() => toggleCollapsed(key)}
                sx={(theme) => ({
                  cursor: 'pointer',
                  bgcolor: theme.palette.grey[50],
                  '&:hover': { bgcolor: theme.palette.grey[100] },
                })}
              >
                <TableCell colSpan={3}>
                  <Stack direction="row" justifyContent="space-between" alignItems="center">
                    <Typography variant="body2" fontWeight={600}>
                      {category.title}
                    </Typography>
                    <Motion key={key} type={'rotate'} animate={isExpanded}>
                      <ExpandMoreOutlined fontSize={'small'} />
                    </Motion>
                  </Stack>
                </TableCell>
              </TableRow>
            ) : (
              <TableRow sx={{ backgroundColor: 'transparent' }}>
                <StyledSubCategoryTableCell colSpan={3} sx={{ pl: depth + 1 }}>
                  <Typography variant="body2">{category.title}</Typography>
                </StyledSubCategoryTableCell>
              </TableRow>
            )}

            <TableRowCollapse
              open={isExpanded}
              tableRowProps={{ sx: { backgroundColor: 'transparent', '&:hover': { backgroundColor: 'transparent' } } }}
              tableCellProps={{ colSpan: 3, padding: 'none' }}
            >
              <TableContainer key={key}>
                <Table sx={{ tableLayout: 'fixed' }}>
                  <TableBody>
                    {category.values.map((value) => (
                      <TableRow key={value.id}>
                        <StyledValueTableCell sx={{ py: 2, pl: Math.max(1, depth) + 1 }}>
                          {value.title}
                        </StyledValueTableCell>
                        <StyledValueTableCell align="right" sx={{ whiteSpace: 'nowrap' }}>
                          {formatCurrency(value.value)}
                        </StyledValueTableCell>
                        <StyledValueTableCell>
                          <Autocomplete
                            size="small"
                            fullWidth
                            value={value.scorecardCategories[0] ?? null}
                            options={Object.values(CalculatorsEnumsFinancialScorecardImportCategory)}
                            onChange={(_, scorecardCategory) => {
                              onUpdateMapping(
                                value.id,
                                scorecardCategory as TypeOfCalculatorsEnumsFinancialScorecardImportCategory | null
                              );
                            }}
                            renderInput={(params) => <TextField {...params} />}
                          />
                        </StyledValueTableCell>
                      </TableRow>
                    ))}

                    {category.categories &&
                      category.categories.length > 0 &&
                      renderCategories(category.categories, key, depth + 1)}
                  </TableBody>
                </Table>
              </TableContainer>
            </TableRowCollapse>
          </Fragment>
        );
      });
    },
    [onUpdateMapping, collapsed, toggleCollapsed]
  );

  return (
    <Table>
      <TableHead>
        <TableRow>
          <TableCell>Description</TableCell>
          <TableCell align="right">Value</TableCell>
          <TableCell>Mapped Field</TableCell>
        </TableRow>
      </TableHead>
      <TableBody>{renderCategories(year.categories, year.year)}</TableBody>
    </Table>
  );
};
