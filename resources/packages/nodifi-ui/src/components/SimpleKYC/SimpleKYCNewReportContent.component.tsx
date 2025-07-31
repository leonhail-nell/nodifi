import ArrowDownward from '@mui/icons-material/ArrowDownward';
import ArrowUpward from '@mui/icons-material/ArrowUpward';
import ChevronRight from '@mui/icons-material/ChevronRight';
import { TabContext, TabList, TabPanel } from '@mui/lab';
import {
  Box,
  Button,
  Chip,
  Grid,
  IconButton,
  Stack,
  styled,
  Tab,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableHeadProps,
  TableRow,
  Typography,
} from '@mui/material';
import { SyntheticEvent, useCallback, useMemo, useState } from 'react';
import { SortOrder, TypeOfReportOptions, TypeOfSortOrder } from '../../constants';
import { UseStepperReturn } from '../../hooks/useStepper';
import { SimpleKYCNewReportStepper, SimpleKYCNewReportSteps } from '../../pages/SimpleKYC/SimpleKYCNewReport.page';
import { SimpleKYSearchCData } from '../../types';
import { SearchField } from '../Forms/SearchField.component';
import { SimpleKYCReportOptions } from './SimpleKYCReportOptions.component';

const StyledTableHead = styled(TableHead)<TableHeadProps>(({ theme }) => ({
  '& th': {
    color: 'rgba(96, 96, 96)',
    backgroundColor: theme.palette.grey[100],
  },
  height: 40,
}));

interface SimpleKYCNewReportContentProps {
  stepper: UseStepperReturn<SimpleKYCNewReportStepper>;
  entities: SimpleKYSearchCData[];
  onSearchFieldChange: (value: string) => void;
  onBlur: () => void;
  onGenerateSimpleKYC: (selectedReport: SimpleKYSearchCData | null) => void;
  onOptionClick: (option: TypeOfReportOptions) => void;
  reportOption: TypeOfReportOptions;
}

export const SimpleKYCNewReportContent = ({
  stepper,
  entities,
  onSearchFieldChange,
  onBlur,
  onGenerateSimpleKYC,
  onOptionClick,
  reportOption,
}: SimpleKYCNewReportContentProps) => {
  const [order, setOrder] = useState<TypeOfSortOrder>(SortOrder.asc);
  const [businessDetailsTab, setBusinessDetailsTab] = useState('1');
  const [selectedReport, setSelectedReport] = useState<SimpleKYSearchCData | null>(null);

  const filteredEntities = useMemo(() => {
    return entities.sort((a, b) => {
      return order === SortOrder.asc
        ? a.entity['name'].localeCompare(b.entity['name'])
        : b.entity['name'].localeCompare(a.entity['name']);
    });
  }, [entities, order]);

  const handleBusinessDetailsChange = useCallback((_e: SyntheticEvent, newValue: string) => {
    setBusinessDetailsTab(newValue);
  }, []);

  const handleToggleOrder = useCallback(() => {
    const newOrder = order === SortOrder.asc ? SortOrder.desc : SortOrder.asc;
    setOrder(newOrder);
  }, [order]);

  return (
    <Stack>
      {stepper.isCurrent(SimpleKYCNewReportSteps.findSelectABN) && (
        <Stack>
          <SearchField
            onSearch={onSearchFieldChange}
            onBlur={onBlur}
            endInputAdornment={
              <Stack direction="row" spacing={2} alignItems={'center'} justifyContent="space-between">
                <Box>
                  <Typography fontSize={12} sx={(theme) => ({ color: theme.palette.grey[500] })} noWrap>
                    {filteredEntities.length}
                    {filteredEntities.length === 1 ? ' Result' : ' Results'}
                  </Typography>
                </Box>
                <Button
                  onClick={handleToggleOrder}
                  size="small"
                  variant="text"
                  startIcon={order === SortOrder.asc ? <ArrowDownward /> : <ArrowUpward />}
                >
                  Entity
                </Button>
              </Stack>
            }
          />
          <TableContainer>
            <Table stickyHeader>
              <StyledTableHead>
                <TableRow>
                  <TableCell size="small" sx={{ fontWeight: 700 }}>
                    ABN
                  </TableCell>
                  <TableCell />
                  <TableCell size="small" sx={{ fontWeight: 700 }}>
                    Entity
                  </TableCell>
                  <TableCell size="small" sx={{ fontWeight: 700 }}>
                    Type
                  </TableCell>
                  <TableCell size="small"></TableCell>
                </TableRow>
              </StyledTableHead>
              <TableBody>
                {filteredEntities.map((entity) => (
                  <TableRow
                    hover
                    key={entity.id}
                    onClick={() => {
                      stepper.goToNext();
                      setSelectedReport(entity);
                    }}
                    sx={{
                      cursor: 'pointer',
                    }}
                  >
                    <TableCell width={120}>
                      <Typography variant="body1">{entity.abn}</Typography>
                    </TableCell>
                    <TableCell sx={{ paddingLeft: 0 }}>
                      <Chip
                        size="small"
                        sx={(theme) => ({
                          backgroundColor:
                            entity.status.value === 'Cancelled'
                              ? theme.palette.error.lighter
                              : theme.palette.primary.lighter,
                          color:
                            entity.status.value === 'Cancelled' ? theme.palette.error.main : theme.palette.primary.main,
                        })}
                        label={entity.status.value}
                      />
                    </TableCell>
                    <TableCell>
                      <Typography variant="body1">{entity.entity.name}</Typography>
                    </TableCell>
                    <TableCell width={250} sx={{ textWrap: 'nowrap' }}>
                      <Typography variant="body1">{entity.entity.type}</Typography>
                    </TableCell>
                    <TableCell width={100} align="right">
                      <IconButton sx={{ p: 0 }}>
                        <ChevronRight />
                      </IconButton>
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
            {entities.length === 0 && (
              <Box sx={{ width: '100%', p: '20px' }}>
                <Typography variant="body1">No Results Found</Typography>
              </Box>
            )}
          </TableContainer>
        </Stack>
      )}

      {stepper.isCurrent(SimpleKYCNewReportSteps.reviewAndGenerate) && (
        <Stack spacing={1} py={2}>
          <TabContext value={businessDetailsTab}>
            <Grid container rowSpacing={4} columnSpacing={8}>
              <Grid item xs={12} sm={12} md={6}>
                <Stack direction="column" spacing={2} sx={{ marginBottom: 2 }}>
                  <Typography variant="h4">Business Details</Typography>
                </Stack>
                <Box sx={{ borderBottom: 1, borderColor: 'divider' }}>
                  <TabList onChange={handleBusinessDetailsChange}>
                    <Tab value="1" sx={{ textTransform: 'none' }} label="Current" />
                    <Tab value="2" sx={{ textTransform: 'none' }} label="Historical" />
                  </TabList>
                </Box>
                <TabPanel value="1" sx={{ padding: 0 }}>
                  <Grid container columnSpacing={8} paddingTop={2}>
                    <Grid item xs={12} sm={12} md={6}>
                      <Stack direction="column" marginBottom={2}>
                        <Typography variant="body1" sx={{ color: (theme) => theme.palette.text.disabled }}>
                          Entity Name
                        </Typography>
                        <Typography variant="body1" fontWeight={700}>
                          {selectedReport?.entity?.name ? selectedReport?.entity?.name : '—'}
                        </Typography>
                      </Stack>
                      <Stack direction="column" marginBottom={2}>
                        <Typography variant="body1" sx={{ color: (theme) => theme.palette.text.disabled }}>
                          ABN
                        </Typography>
                        <Typography variant="body1" fontWeight={700}>
                          {selectedReport?.abn ? selectedReport?.abn : '—'}
                        </Typography>
                      </Stack>
                      <Stack direction="column" marginBottom={2}>
                        <Typography variant="body1" sx={{ color: (theme) => theme.palette.text.disabled }}>
                          ABN Status
                        </Typography>
                        <Typography variant="body1" fontWeight={700}>
                          {selectedReport?.status?.value ? selectedReport?.status?.value : '—'}
                        </Typography>
                      </Stack>
                      <Stack direction="column" marginBottom={2}>
                        <Typography variant="body1" sx={{ color: (theme) => theme.palette.text.disabled }}>
                          Main Business Location
                        </Typography>
                        <Typography variant="body1" fontWeight={700}>
                          &mdash;
                        </Typography>
                      </Stack>
                    </Grid>
                    <Grid item xs={12} sm={12} md={6}>
                      <Stack direction="column" marginBottom={2}>
                        <Typography variant="body1" sx={{ color: (theme) => theme.palette.text.disabled }}>
                          Entity Type
                        </Typography>
                        <Typography variant="body1" fontWeight={700}>
                          {selectedReport?.entity?.type ? selectedReport?.entity?.type : '—'}
                        </Typography>
                      </Stack>
                      <Stack direction="column" marginBottom={2}>
                        <Typography variant="body1" sx={{ color: (theme) => theme.palette.text.disabled }}>
                          ACN
                        </Typography>
                        <Typography variant="body1" fontWeight={700}>
                          {selectedReport?.acn ? selectedReport?.acn : '—'}
                        </Typography>
                      </Stack>
                      <Stack direction="column" marginBottom={2}>
                        <Typography variant="body1" sx={{ color: (theme) => theme.palette.text.disabled }}>
                          {'Goods and Services Tax (GST)'}
                        </Typography>
                        <Typography variant="body1" fontWeight={700}>
                          &mdash;
                        </Typography>
                      </Stack>
                    </Grid>
                  </Grid>
                </TabPanel>

                <TabPanel value="2" sx={{ padding: 0 }}>
                  <Stack direction="column" paddingTop={2}>
                    <Typography variant="body1" sx={{ color: (theme) => theme.palette.text.disabled }}>
                      No data available
                    </Typography>
                  </Stack>
                </TabPanel>
              </Grid>
              <Grid item xs={12} sm={12} md={6}>
                <Stack direction="column" spacing={2}>
                  <Typography variant="h4">Report Option</Typography>
                  <SimpleKYCReportOptions value={reportOption} onClick={onOptionClick} />
                </Stack>
              </Grid>
            </Grid>
          </TabContext>
          <Stack
            direction="row"
            spacing={2}
            justifyContent={'end'}
            sx={(theme) => ({
              paddingY: 2,
              borderTop: `1px solid ${theme.palette.grey[300]}`,
            })}
          >
            <Button
              disableElevation
              variant="contained"
              color="primary"
              onClick={() => onGenerateSimpleKYC(selectedReport)}
            >
              Run Report
            </Button>
          </Stack>
        </Stack>
      )}
    </Stack>
  );
};
