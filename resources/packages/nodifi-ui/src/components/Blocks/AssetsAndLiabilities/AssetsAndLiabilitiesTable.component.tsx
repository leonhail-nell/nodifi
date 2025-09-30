import Description from '@mui/icons-material/Description';
import UnfoldMore from '@mui/icons-material/UnfoldMore';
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
import { isEmpty } from 'lodash';
import { useCallback, useMemo, useState } from 'react';
import { AssetsAndLiabilitiesTableColumnConfig, AssetsAndLiabilitiesTableSections } from '../../../constants';
import { IllionInsightsDrawer } from '../../Applications/IllionInsightsDrawer/IllionInsightsDrawer.component';
import { BankStatementsLoader } from '../../BankStatements/BankStatementsLoader.component';
import { IllionInsightsCard } from '../../Cards/IllionInsightsCard.component';
import { KeyValue } from '../../common/KeyValue.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';
import { AssetsAndLiabilitiesTableCategory } from './AssetsAndLiabilitiesTableCategory.component';

type AssetsAndLiabilitiesTableProps = {
  assetsLiabilities?: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData | null;
  onClickRow?: (id: string, kindId: string) => void;
  onDownload?: () => void;
  showHeaderTotals?: boolean;
  showOwners?: boolean;
};

export const AssetsAndLiabilitiesTable = ({
  assetsLiabilities,
  onClickRow = () => {},
  onDownload,
  showHeaderTotals = false,
  showOwners = false,
}: AssetsAndLiabilitiesTableProps) => {
  const sections = useMemo(
    () => [
      { name: AssetsAndLiabilitiesTableSections.Property, data: assetsLiabilities?.property },
      { name: AssetsAndLiabilitiesTableSections.Vehicles, data: assetsLiabilities?.vehicles },
      { name: AssetsAndLiabilitiesTableSections.CashInBank, data: assetsLiabilities?.cashInBank },
      { name: AssetsAndLiabilitiesTableSections.OtherInvestments, data: assetsLiabilities?.otherInvestments },
      { name: AssetsAndLiabilitiesTableSections.CardsAndCredit, data: assetsLiabilities?.cardsAndCredit },
      { name: AssetsAndLiabilitiesTableSections.OtherLoans, data: assetsLiabilities?.otherLoans },
      { name: AssetsAndLiabilitiesTableSections.OtherLiabilities, data: assetsLiabilities?.otherLiabilities },
      { name: AssetsAndLiabilitiesTableSections.HomeContents, data: assetsLiabilities?.homeContents },
    ],
    [assetsLiabilities]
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

  const isAssetsAndLiabilitiesEmpty = useMemo(
    () =>
      isEmpty(assetsLiabilities?.property?.rows) &&
      isEmpty(assetsLiabilities?.vehicles.rows) &&
      isEmpty(assetsLiabilities?.cashInBank.rows) &&
      isEmpty(assetsLiabilities?.otherInvestments.rows) &&
      isEmpty(assetsLiabilities?.cardsAndCredit.rows) &&
      isEmpty(assetsLiabilities?.otherLoans.rows) &&
      isEmpty(assetsLiabilities?.otherLiabilities.rows) &&
      isEmpty(assetsLiabilities?.homeContents.rows),
    [assetsLiabilities]
  );

  return (
    <Stack spacing={2} flex={1} marginTop={1}>
      <Stack spacing={1} direction={'row'} justifyContent={showHeaderTotals ? 'space-between' : 'flex-end'}>
        {showHeaderTotals && (
          <Stack direction={'row'} spacing={6}>
            <KeyValue keyText={'Assets'} valueText={assetsLiabilities?.totals.assetValue.currency} />
            <KeyValue keyText={'Borrowed'} valueText={assetsLiabilities?.totals.borrowed.currency} />
            <KeyValue keyText={'Owning'} valueText={assetsLiabilities?.totals.owing.currency} />
            <KeyValue keyText={'Monthly Expenses'} valueText={assetsLiabilities?.totals.monthlyExpense.currency} />
          </Stack>
        )}
        <Button variant={'text'} startIcon={<UnfoldMore />} onClick={handleExpandCollapse}>
          {allExpanded ? 'Collapse All' : 'Expand All'}
        </Button>
        {onDownload && (
          <Button
            variant={'light'}
            startIcon={<Description />}
            onClick={onDownload}
            disabled={isAssetsAndLiabilitiesEmpty}
          >
            Generate SOP
          </Button>
        )}
      </Stack>

      <Stack direction={'row'}>
        <BankStatementsLoader>
          <IllionInsightsCard />
        </BankStatementsLoader>
      </Stack>

      <TableContainer data-testid={'asset-liabilities-table'}>
        <Table sx={{ tableLayout: 'fixed' }}>
          <TableHead>
            <StyledTableRow noCursor>
              {Object.values(AssetsAndLiabilitiesTableColumnConfig).map((column, key) =>
                column.name === AssetsAndLiabilitiesTableColumnConfig.Owners.name && !showOwners ? null : (
                  <TableCell key={key} {...column}>
                    <Typography variant={'body2'}>{column.name}</Typography>
                  </TableCell>
                )
              )}
            </StyledTableRow>
          </TableHead>
          {isAssetsAndLiabilitiesEmpty ? (
            <TableBody>
              <StyledTableRow noCursor>
                <TableCell colSpan={showOwners ? 7 : 6}>No Assets & Liabilities Found</TableCell>
              </StyledTableRow>
            </TableBody>
          ) : (
            <>
              <TableBody>
                {sections.map(
                  (section) =>
                    section.data?.rows &&
                    section.data?.rows?.length > 0 && (
                      <AssetsAndLiabilitiesTableCategory
                        key={section.name}
                        name={section.name}
                        columns={AssetsAndLiabilitiesTableColumnConfig}
                        data={section.data}
                        showOwners={showOwners}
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
                  {showOwners && <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Owners}></TableCell>}
                  <TableCell {...AssetsAndLiabilitiesTableColumnConfig.AssetValue}>
                    {assetsLiabilities?.totals.assetValue.currency}
                  </TableCell>
                  <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Borrowed}>
                    {assetsLiabilities?.totals.borrowed.currency}
                  </TableCell>
                  <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Owing}>
                    {assetsLiabilities?.totals.owing.currency}
                  </TableCell>
                  <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Expenses}>
                    {assetsLiabilities?.totals.monthlyExpense.currency}
                  </TableCell>
                  <TableCell {...AssetsAndLiabilitiesTableColumnConfig.Actions}></TableCell>
                </StyledTableRow>
              </TableFooter>
            </>
          )}
        </Table>
      </TableContainer>
      <IllionInsightsDrawer />
    </Stack>
  );
};
