import FileOpenOutlined from '@mui/icons-material/FileOpenOutlined';
import FilterList from '@mui/icons-material/FilterList';
import Sync from '@mui/icons-material/Sync';
import {
  Box,
  Button,
  Chip,
  IconButton,
  Link,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TablePagination,
  TableRow,
  Typography,
} from '@mui/material';
import { EquifaxEnumsReportType, EquifaxEnumsStatus, TypeOfEquifaxEnumsStatus } from '@nodifi/types';
import { isKeywordPresent } from '@nodifi/utils';
import { useQueryClient } from '@tanstack/react-query';
import { compareDesc, format, parseISO } from 'date-fns';
import { MouseEvent, useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router';
import {
  DateFormat,
  EQUIFAX_DEFAULT_ROWS_PER_PAGE,
  EQUIFAX_FILTER_REPORT_DEFAULT_VALUE,
  EQUIFAX_FILTER_USER_DEFAULT_VALUE,
  EquifaxReportTypeRouteMap,
  Modal,
} from '../../constants';
import { useEquifaxReports, useEquifaxSummary, useModal } from '../../hooks';
import { EquifaxFilters, EquifaxReportHistoryQuery } from '../../types';
import { Motion } from '../common/Motion';
import { PageLoader } from '../common/Page/PageLoader';
import { SearchField } from '../Forms/SearchField.component';
import { EquifaxReportIndexFilter } from './EquifaxReportIndexFilter.component';
import { EquifaxReportSummary } from './EquifaxReportSummary.component';

export const EquifaxReportIndex = () => {
  const [reportHistoryQuery, setReportHistoryQuery] = useState<EquifaxReportHistoryQuery>({
    per_page: EQUIFAX_DEFAULT_ROWS_PER_PAGE,
  });

  const { isSuccess: canUseSummary } = useEquifaxSummary();
  const { data, isFetched, isSuccess: equifaxReportsIsSuccess } = useEquifaxReports(reportHistoryQuery);
  const navigate = useNavigate();
  const [open] = useModal(Modal.EquifaxReportFilterPopover);
  const queryClient = useQueryClient();

  const [anchorEl, setAnchorEl] = useState<HTMLElement>();
  const [searchTerm, setSearchTerm] = useState('');
  const [page, setPage] = useState(0);
  const [filters, setFilters] = useState<EquifaxFilters>({
    reportType: EQUIFAX_FILTER_REPORT_DEFAULT_VALUE,
    user: EQUIFAX_FILTER_USER_DEFAULT_VALUE,
    dateFrom: undefined,
    dateTo: undefined,
  });

  const handleShowFilter = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      setAnchorEl(e.currentTarget);
      open();
    },
    [setAnchorEl, open]
  );

  const getFilterQueries = (data: EquifaxFilters) => {
    return {
      per_page: EQUIFAX_DEFAULT_ROWS_PER_PAGE,
      ...data,
      reportType: data.reportType === EQUIFAX_FILTER_REPORT_DEFAULT_VALUE ? undefined : data.reportType,
      user: data.user === EQUIFAX_FILTER_USER_DEFAULT_VALUE ? undefined : data.user,
    };
  };

  const handleChangeFilter = useCallback(
    (data: EquifaxFilters) => {
      setFilters(data);
      setReportHistoryQuery(getFilterQueries(data));
      setPage(0);
    },
    [setFilters, setPage, setReportHistoryQuery]
  );

  const handleChangePage = (_event: MouseEvent<HTMLButtonElement> | null, newPage: number) => {
    setReportHistoryQuery({
      page: (newPage > page ? page + 1 : page - 1) + 1,
      ...getFilterQueries(filters),
    });
    setPage(newPage);
  };

  const handleRowClick = useCallback(
    (report: App.Equifax.Data.EquifaxReportData) => {
      navigate(`${EquifaxReportTypeRouteMap[report.reportType]}/${report.id}`);
    },
    [navigate]
  );

  const isRunning = useCallback(
    (status: TypeOfEquifaxEnumsStatus) =>
      status === EquifaxEnumsStatus.Running || status === EquifaxEnumsStatus.Pending,
    []
  );

  const filteredData = useMemo(() => {
    const keyword = searchTerm.toLocaleLowerCase().trim();
    return (
      data?.data
        .filter((d: App.Equifax.Data.EquifaxReportData) => isKeywordPresent(keyword, d.description))
        .sort((a, b) => compareDesc(parseISO(a.createdAt), parseISO(b.createdAt))) ?? []
    );
  }, [data, searchTerm]);

  const activeFilterCount = useMemo(() => {
    return Object.values(filters).filter((value) => {
      if (value === EQUIFAX_FILTER_REPORT_DEFAULT_VALUE || value === EQUIFAX_FILTER_USER_DEFAULT_VALUE) return false;
      return !!value;
    }).length;
  }, [filters]);

  useEffect(() => {
    if (equifaxReportsIsSuccess) {
      queryClient.invalidateQueries({ queryKey: ['equifax', undefined, 'score-seeker-report'] });
      queryClient.invalidateQueries({ queryKey: ['equifax', undefined, 'ppsr-details'] });
      queryClient.invalidateQueries({ queryKey: ['equifax', undefined, 'apply-report'] });
      queryClient.invalidateQueries({ queryKey: ['equifax', undefined, 'beneficial-owner'] });
      queryClient.invalidateQueries({ queryKey: ['applications', undefined, 'insights'] });
    }
  }, [queryClient, equifaxReportsIsSuccess]);

  return (
    <Stack spacing={2}>
      {canUseSummary && (
        <Stack spacing={2} mt={2}>
          <EquifaxReportSummary />
          <Typography variant="h3">Full History</Typography>
        </Stack>
      )}
      <SearchField
        onSearch={(text) => setSearchTerm(text)}
        endInputAdornment={
          <Stack direction="row" spacing={2} alignItems={'center'} justifyContent="space-between">
            <Box>
              <Typography variant="small" sx={(theme) => ({ color: theme.palette.grey[500] })} noWrap>
                {filteredData.length}
                {filteredData.length === 1 ? ' Result' : ' Results'}
              </Typography>
            </Box>
            <Button variant="text" color="inherit" onClick={handleShowFilter}>
              <Stack direction="row" spacing={1} alignItems="center">
                <FilterList fontSize="small" />
                <Typography>
                  {activeFilterCount} {activeFilterCount === 1 ? ' Active Filter' : ' Active Filters'}
                </Typography>
              </Stack>
            </Button>
          </Stack>
        }
      />
      <TableContainer sx={{ width: '100%', margin: 'auto', maxHeight: 'calc(100vh - 320px)' }}>
        <Table stickyHeader>
          <TableHead>
            <TableRow>
              <TableCell>Report Type</TableCell>
              <TableCell width={'50%'}>Description</TableCell>
              <TableCell>Status</TableCell>
              <TableCell>Date</TableCell>
              <TableCell></TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {isFetched ? (
              filteredData.map((report) => (
                <TableRow key={report.id}>
                  <TableCell onClick={() => handleRowClick(report)}>
                    <Typography>{report.reportType}</Typography>
                  </TableCell>
                  <TableCell onClick={() => handleRowClick(report)}>
                    <Typography>{report.description}</Typography>
                  </TableCell>
                  <TableCell onClick={() => handleRowClick(report)}>
                    <Chip
                      icon={
                        isRunning(report.status) ? (
                          <Motion type="spin" animate={true}>
                            <Sync color="info" sx={{ display: 'block' }} />
                          </Motion>
                        ) : undefined
                      }
                      size="small"
                      variant={
                        isRunning(report.status)
                          ? 'info'
                          : report.status === EquifaxEnumsStatus.Failed
                            ? 'error'
                            : 'success'
                      }
                      label={report.status}
                    />
                  </TableCell>
                  <TableCell onClick={() => handleRowClick(report)}>
                    <Typography variant="small">{format(report.createdAt, DateFormat.DAY_MONTH_YEAR)}</Typography>
                  </TableCell>
                  <TableCell align="right">
                    {report.status === EquifaxEnumsStatus.Complete &&
                      (report.reportType === EquifaxEnumsReportType.Apply ||
                        report.reportType === EquifaxEnumsReportType.CommercialApply) && (
                        <Link
                          href={report.links?.pdf}
                          download={`equifax-apply-report${format(new Date(), 'yyyyMMddss')}.pdf`}
                        >
                          <IconButton color="primary" size="small">
                            <FileOpenOutlined fontSize="small" />
                          </IconButton>
                        </Link>
                      )}
                  </TableCell>
                </TableRow>
              ))
            ) : (
              <TableRow>
                <TableCell colSpan={12}>
                  <Box position={'relative'} height={44}>
                    <PageLoader isLoading />
                  </Box>
                </TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
      {isFetched && (
        <TablePagination
          count={data?.meta?.total ?? -1}
          page={page}
          component="div"
          onPageChange={handleChangePage}
          rowsPerPage={EQUIFAX_DEFAULT_ROWS_PER_PAGE}
          rowsPerPageOptions={[]}
          slotProps={{
            actions: {
              nextButton: {
                disabled: !data?.meta?.next_page_url,
              },
              previousButton: {
                disabled: !data?.meta?.prev_page_url,
              },
            },
          }}
        />
      )}
      <EquifaxReportIndexFilter onChange={handleChangeFilter} anchorEl={anchorEl} filters={filters} />
    </Stack>
  );
};
