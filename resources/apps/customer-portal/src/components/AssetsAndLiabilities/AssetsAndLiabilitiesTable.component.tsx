import ExpandMoreOutlined from '@mui/icons-material/ExpandMoreOutlined';
import { Chip, IconButton, Stack, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import { KeyValue, LayoutGrid, Motion, StyledTableRow, TableRowCollapse } from '@nodifi/ui';
import {
  assetKinds,
  AssetsAndLiabilitiesTableSections,
  monthlyExpenseKinds,
  owingKinds,
} from '@nodifi/ui/src/constants';
import { itemExists } from '@nodifi/utils';
import { useCallback, useMemo, useState } from 'react';

type AssetsAndLiabilitiesTableProps = {
  assetsLiabilities?: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.IndexApplicantData | null;
  onClickRow?: (id: string, kindId: string) => void;
};

export const AssetsAndLiabilitiesTable = ({
  assetsLiabilities,
  onClickRow = () => {},
}: AssetsAndLiabilitiesTableProps) => {
  const sections = useMemo(
    () =>
      [
        { name: AssetsAndLiabilitiesTableSections.Property, data: assetsLiabilities?.property },
        { name: AssetsAndLiabilitiesTableSections.Vehicles, data: assetsLiabilities?.vehicles },
        { name: AssetsAndLiabilitiesTableSections.CashInBank, data: assetsLiabilities?.cashInBank },
        { name: AssetsAndLiabilitiesTableSections.OtherInvestments, data: assetsLiabilities?.otherInvestments },
        { name: AssetsAndLiabilitiesTableSections.CardsAndCredit, data: assetsLiabilities?.cardsAndCredit },
        { name: AssetsAndLiabilitiesTableSections.OtherLoans, data: assetsLiabilities?.otherLoans },
        { name: AssetsAndLiabilitiesTableSections.OtherLiabilities, data: assetsLiabilities?.otherLiabilities },
        { name: AssetsAndLiabilitiesTableSections.HomeContents, data: assetsLiabilities?.homeContents },
      ].filter((section) => (section.data?.rows.length ?? 0) > 0),
    [assetsLiabilities]
  );

  const [expanded, setExpanded] = useState<string[]>([]);

  const toggleExpanded = useCallback((id: string) => {
    setExpanded((prev) => (prev.includes(id) ? prev.filter((i) => i !== id) : [...prev, id]));
  }, []);

  return (
    <>
      <Stack spacing={2} flex={1} marginTop={1} marginX={-2}>
        <TableContainer data-testid={'asset-liabilities-table'}>
          <Table width={'100%'} sx={{ tableLayout: 'fixed' }}>
            <TableBody>
              {sections.map((section) => (
                <>
                  <StyledTableRow onClick={() => toggleExpanded(section.name)} sx={{ marginX: -2 }}>
                    <TableCell colSpan={2}>
                      <Typography variant={'body2'} textTransform={'capitalize'}>
                        {section.name}
                      </Typography>
                    </TableCell>
                    <TableCell size={'small'}>
                      <Stack flexDirection={'row'} alignItems={'center'} justifyContent={'flex-end'} spacing={2}>
                        <Chip label={section.data?.rows.length || 0} size={'small'} variant={'light'} />
                        <IconButton
                          size={'small'}
                          onClick={(e) => {
                            e.stopPropagation();
                            toggleExpanded(section.name);
                          }}
                        >
                          <Motion key={section.name} type={'rotate'} animate={expanded.includes(section.name)}>
                            <ExpandMoreOutlined fontSize={'small'} />
                          </Motion>
                        </IconButton>
                      </Stack>
                    </TableCell>
                  </StyledTableRow>

                  <TableRowCollapse
                    open={expanded.includes(section.name)}
                    tableRowProps={{ sx: (theme) => ({ backgroundColor: theme.palette.grey[100] }) }}
                    tableCellProps={{ colSpan: 3, padding: 'none' }}
                  >
                    {section.data?.rows.map((row) => (
                      <TableContainer key={row.id}>
                        <Table
                          sx={{
                            tableLayout: 'fixed',
                          }}
                        >
                          <TableBody onClick={() => onClickRow(row.id || '', row.kind || '')}>
                            <Stack spacing={1} paddingX={2} paddingY={1.5}>
                              <Stack>
                                <Typography variant={'body2'}>{row.details1}</Typography>
                                {row.details3 !== '' && (
                                  <Typography variant={'small'} color={'textSecondary'} noWrap>
                                    {row.details3}
                                  </Typography>
                                )}
                              </Stack>
                              <LayoutGrid breakPoints={{ xs: 4 }} spacing={{ xs: 0.5, sm: 1.5 }}>
                                {itemExists(assetKinds, row.kind) && (
                                  <KeyValue
                                    keyText={'Asset Value'}
                                    keyProps={{ fontSize: '12px' }}
                                    valueText={row.assetValue.currency}
                                    valueProps={{ fontSize: '12px' }}
                                  />
                                )}
                                {itemExists(owingKinds, row.kind) && (
                                  <KeyValue
                                    keyText={'Owing'}
                                    keyProps={{ fontSize: '12px' }}
                                    valueText={row.owing.currency}
                                    valueProps={{ fontSize: '12px' }}
                                  />
                                )}
                                {itemExists(monthlyExpenseKinds, row.kind) && (
                                  <KeyValue
                                    keyText={'Monthly Expense'}
                                    keyProps={{ fontSize: '12px' }}
                                    valueText={row.monthlyExpense.currency}
                                    valueProps={{ fontSize: '12px' }}
                                  />
                                )}
                              </LayoutGrid>
                            </Stack>
                          </TableBody>
                        </Table>
                      </TableContainer>
                    ))}
                  </TableRowCollapse>
                </>
              ))}
            </TableBody>
          </Table>
        </TableContainer>
      </Stack>
      <Stack
        direction={'row'}
        alignItems={'center'}
        justifyContent={'space-between'}
        sx={{
          backgroundColor: (theme) => theme.palette.primary.lighter,
          borderRadius: 0.5,
        }}
        paddingY={1.5}
        paddingX={2}
      >
        <Typography>Total Asset Value</Typography>
        <Typography variant={'body2'}>{assetsLiabilities?.totals.assetValue.currency || '$0.00'}</Typography>
      </Stack>
    </>
  );
};
