import ArrowDownward from '@mui/icons-material/ArrowDownward';
import ArrowUpward from '@mui/icons-material/ArrowUpward';
import ChevronLeft from '@mui/icons-material/ChevronLeft';
import ChevronRight from '@mui/icons-material/ChevronRight';
import TabContext from '@mui/lab/TabContext';
import TabList from '@mui/lab/TabList';
import TabPanel from '@mui/lab/TabPanel';
import {
  Box,
  Button,
  Chip,
  Grid,
  IconButton,
  Stack,
  Tab,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableHeadProps,
  TableRow,
  Typography,
  styled,
} from '@mui/material';
import { debounce } from 'lodash';
import { SyntheticEvent, useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  PageContainer,
  PageLoader,
  SearchField,
  SimpleKYCLoadingScreen,
  SimpleKYCReportOptions,
  Steps,
} from '../../components';
import { LoadingStatus, ReportOptions, SortOrder, TypeOfReportOptions, TypeOfSortOrder } from '../../constants';
import { useGenerateSimpleKYC, useGetIndividualSimpleKYC, useSimpleKYCSearch } from '../../hooks';
import { useSimpleKYCContext } from '../../providers';
import { SimpleKYSearchCData } from '../../types';

const StyledTableHead = styled(TableHead)<TableHeadProps>(({ theme }) => ({
  '& th': {
    color: 'rgba(96, 96, 96)',
    backgroundColor: theme.palette.grey[100],
  },
  height: 40,
}));

export const SimpleKYCNewReport = () => {
  const navigate = useNavigate();
  const [entities, setEntities] = useState<SimpleKYSearchCData[]>([]);
  const [selectedReport, setSelectedReport] = useState<SimpleKYSearchCData | null>(null);
  const [searchTerm, setSearchTerm] = useState('');
  const [changed, setChanged] = useState(false);
  const [order, setOrder] = useState<TypeOfSortOrder>(SortOrder.asc);
  const [businessDetailsTab, setBusinessDetailsTab] = useState('1');
  const [reportOption, setReportOption] = useState<TypeOfReportOptions>(ReportOptions.RunFill);
  const [currentStep, setCurrentStep] = useState(0);
  const [reportStatusPending, setReportStatusPending] = useState(false);
  const [showLoadingScreen, setShowLoadingScreen] = useState(false);

  const generateSimpleKYC = useGenerateSimpleKYC();
  const { setSelectedEntity, setGroupsDialog, selectedEntity } = useSimpleKYCContext();

  const { data, status, isFetching: isSearchFetching } = useSimpleKYCSearch(searchTerm, changed);

  const individualSKYCResponse = useGetIndividualSimpleKYC(String(selectedEntity?.id), reportStatusPending);

  const handleChange = (text: string) => {
    if (text.length > 1) {
      setSearchTerm(text);
      setChanged(true);
    } else {
      setEntities([]);
      setChanged(false);
    }
  };

  const debouncedSearchFieldChange = useMemo(() => debounce(handleChange, 800), []);

  useEffect(() => {
    if (status === LoadingStatus.Loading) return;

    if (data) {
      setEntities(data);
    }

    return () => {
      debouncedSearchFieldChange.cancel();
    };
  }, [status, data, debouncedSearchFieldChange]);

  useEffect(() => {
    if (
      individualSKYCResponse?.data &&
      individualSKYCResponse?.data?.data.status.name === 'Complete' &&
      reportStatusPending
    ) {
      setSelectedEntity(individualSKYCResponse?.data.data);
      setReportStatusPending(false);
      setGroupsDialog(true);
    }
  }, [individualSKYCResponse, reportStatusPending, setSelectedEntity, setGroupsDialog]);

  const handleBlur = useCallback(() => {
    setChanged(false);
  }, []);

  const handleToggleOrder = useCallback(() => {
    const newOrder = order === SortOrder.asc ? SortOrder.desc : SortOrder.asc;
    setOrder(newOrder);
  }, [order]);

  const filteredEntities = useCallback(() => {
    return entities.sort((a, b) => {
      return order === SortOrder.asc
        ? a.entity['name'].localeCompare(b.entity['name'])
        : b.entity['name'].localeCompare(a.entity['name']);
    });
  }, [entities, order]);

  const handleBusinessDetailsChange = useCallback((_e: SyntheticEvent, newValue: string) => {
    setBusinessDetailsTab(newValue);
  }, []);

  const handleOptionClick = (option: TypeOfReportOptions) => {
    setReportOption(option);
  };

  const handleGenerateSimpleKYC = useCallback(async () => {
    setShowLoadingScreen(true);

    const payload = {
      abn: selectedReport?.abn ?? '',
      acn: selectedReport?.acn ?? '',
      entity: selectedReport?.entity?.name ?? '',
      source: selectedReport?.source ?? '',
    };

    const response = await generateSimpleKYC.mutateAsync(payload);

    setSelectedEntity(response?.data);
    setReportStatusPending(true);
    setShowLoadingScreen(false);

    if (reportOption === ReportOptions.RunFill) {
      if (response?.data.status.name !== 'Pending') {
        setGroupsDialog(true);
      }
    }

    if (reportOption === ReportOptions.RunReview) {
      navigate(`/simplekyc/tree-view/${response?.data?.id}`);
    }
  }, [generateSimpleKYC, navigate, reportOption, selectedReport, setSelectedEntity, setGroupsDialog]);

  if (reportStatusPending || showLoadingScreen) {
    return <SimpleKYCLoadingScreen />;
  }

  return (
    <PageContainer>
      <Stack direction="column" spacing={1}>
        <Stack direction="column" spacing={2}>
          <Box>
            {currentStep == 0 ? (
              <Button onClick={() => navigate(-1)} variant="light" startIcon={<ChevronLeft />}>
                Reports
              </Button>
            ) : (
              <Button onClick={() => setCurrentStep(0)} variant="light" startIcon={<ChevronLeft />}>
                Entity Search
              </Button>
            )}
          </Box>

          <Stack direction="row" spacing={2} alignItems={'center'} justifyContent="space-between">
            <Stack direction="column" spacing={2}>
              <Typography variant="h2">New Simple KYC Report</Typography>
              <Typography variant="h3" sx={{ color: (theme) => theme.palette.text.disabled }}>
                {currentStep == 0 ? 'Find and Select ABN' : 'Review and Generate'}
              </Typography>
            </Stack>
            <Box>
              <Steps index={currentStep} steps={2} />
            </Box>
          </Stack>
          {currentStep == 0 && (
            <SearchField
              onSearch={debouncedSearchFieldChange}
              onBlur={handleBlur}
              endInputAdornment={
                <Stack direction="row" spacing={2} alignItems={'center'} justifyContent="space-between">
                  <Box>
                    <Typography fontSize={12} sx={(theme) => ({ color: theme.palette.grey[500] })} noWrap>
                      {filteredEntities().length}
                      {filteredEntities().length === 1 ? ' Result' : ' Results'}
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
          )}
        </Stack>

        {isSearchFetching && <PageLoader isLoading={true} />}

        <Stack direction="row" spacing={2} useFlexGap flexWrap="wrap">
          {currentStep == 0 ? (
            <TableContainer sx={{ width: '100%', margin: 'auto', maxHeight: 'calc(100vh - 350px)' }}>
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
                  {filteredEntities().map((entity) => (
                    <TableRow
                      hover
                      key={entity.id}
                      onClick={() => {
                        setCurrentStep(1);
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
                              entity.status.value === 'Cancelled'
                                ? theme.palette.error.main
                                : theme.palette.primary.main,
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
          ) : (
            <Box sx={{ width: '100%', pt: 8 }}>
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
                      <SimpleKYCReportOptions value={reportOption} onClick={handleOptionClick} />
                    </Stack>
                  </Grid>
                </Grid>
              </TabContext>
            </Box>
          )}
        </Stack>

        {currentStep === 1 && (
          <Stack
            direction="row"
            spacing={2}
            justifyContent={'end'}
            sx={(theme) => ({
              paddingY: 2,
              borderTop: `1px solid ${theme.palette.grey[300]}`,
            })}
          >
            <Button disableElevation variant="contained" color="primary" onClick={handleGenerateSimpleKYC}>
              Run Report
            </Button>
          </Stack>
        )}
      </Stack>
    </PageContainer>
  );
};
