import { EquifaxReportIndexFilter, Motion, PageLoader, SearchField } from '@/components';
import {
  DateFormat,
  EQUIFAX_DEFAULT_ROWS_PER_PAGE,
  EQUIFAX_FILTER_REPORT_DEFAULT_VALUE,
  EQUIFAX_FILTER_USER_DEFAULT_VALUE,
  EquifaxReportTypeRouteMap,
  LoadingStatus,
  Modal,
} from '@/constants';
import { useEquifaxReports, useModal } from '@/hooks';
import { EquifaxFilters, EquifaxReportHistoryQuery, EquifaxReportHistoryResponseMeta } from '@/types';
import { EquifaxEnumsReportType, EquifaxEnumsStatus, TypeOfEquifaxEnumsStatus } from '@/types/enums';
import { isKeywordPresent } from '@/utils';
import { FileOpenOutlined, FilterList, Sync } from '@mui/icons-material';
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
import { compareDesc, format, parseISO } from 'date-fns';
import { MouseEvent, useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export const EquifaxReportIndex = () => {
  const [reports, setReports] = useState<App.Equifax.Data.EquifaxReportData[]>([]);
  const [anchorEl, setAnchorEl] = useState<HTMLElement>();
  const [searchTerm, setSearchTerm] = useState('');
  const [filters, setFilters] = useState<EquifaxFilters>({
    reportType: EQUIFAX_FILTER_REPORT_DEFAULT_VALUE,
    user: EQUIFAX_FILTER_USER_DEFAULT_VALUE,
    dateFrom: undefined,
    dateTo: undefined,
  });
  const [reportHistoryQuery, setReportHistoryQuery] = useState<EquifaxReportHistoryQuery>({
    per_page: EQUIFAX_DEFAULT_ROWS_PER_PAGE,
  });
  const [tableMeta, setTableMeta] = useState<EquifaxReportHistoryResponseMeta>();
  const [page, setPage] = useState(0);
  const { data, refetch: refetchEquifaxData, status, isFetched } = useEquifaxReports(reportHistoryQuery);
  const navigate = useNavigate();

  const [open] = useModal(Modal.EquifaxReportFilterPopover);

  const handleChange = useCallback((text: string) => {
    setSearchTerm(text);
  }, []);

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

  const filtered = useMemo(() => {
    const keyword = searchTerm.toLocaleLowerCase().trim();
    return reports.filter((d: App.Equifax.Data.EquifaxReportData) => isKeywordPresent(keyword, d.description));
  }, [reports, searchTerm]);

  const filterCount = useMemo(() => {
    return Object.values(filters).filter((value) => {
      if (value === EQUIFAX_FILTER_REPORT_DEFAULT_VALUE || value === EQUIFAX_FILTER_USER_DEFAULT_VALUE) return false;
      return !!value;
    }).length;
  }, [filters]);

  useEffect(() => {
    refetchEquifaxData();
  }, [reportHistoryQuery, refetchEquifaxData]);

  useEffect(() => {
    if (status === LoadingStatus.Success) {
      setReports(data?.data.sort((a, b) => compareDesc(parseISO(a.createdAt), parseISO(b.createdAt))) ?? []);
      setTableMeta(data?.meta);
    }
  }, [data, status, setReports]);

  return (
    <Stack>
      <SearchField
        onSearch={handleChange}
        endInputAdornment={
          <Stack direction="row" spacing={2} alignItems={'center'} justifyContent="space-between">
            <Box>
              <Typography variant="small" sx={(theme) => ({ color: theme.palette.grey[500] })} noWrap>
                {filtered.length}
                {filtered.length === 1 ? ' Result' : ' Results'}
              </Typography>
            </Box>
            <Button variant="text" color="inherit" onClick={handleShowFilter}>
              <Stack direction="row" spacing={1} alignItems="center">
                <FilterList fontSize="small" />
                <Typography>
                  {filterCount} {filterCount === 1 ? ' Active Filter' : ' Active Filters'}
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
              filtered.map((report) => (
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
                    <Typography variant="small">{format(report.createdAt, DateFormat.DAY_MONTH_YEAR_TIME)}</Typography>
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
          count={tableMeta?.total ?? -1}
          page={page}
          component="div"
          onPageChange={handleChangePage}
          rowsPerPage={EQUIFAX_DEFAULT_ROWS_PER_PAGE}
          rowsPerPageOptions={[]}
          slotProps={{
            actions: {
              nextButton: {
                disabled: !tableMeta?.next_page_url,
              },
              previousButton: {
                disabled: !tableMeta?.prev_page_url,
              },
            },
          }}
        />
      )}
      <EquifaxReportIndexFilter onChange={handleChangeFilter} anchorEl={anchorEl} filters={filters} />
    </Stack>
  );
};
