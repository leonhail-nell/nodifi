import { EquifaxReportIndexFilter, Motion, SearchField } from '@/components';
import {
  DateFormat,
  EQUIFAX_FILTER_REPORT_DEFAULT_VALUE,
  EQUIFAX_FILTER_USER_DEFAULT_VALUE,
  LoadingStatus,
  Modal,
} from '@/constants';
import { useDownloadBlob, useEquifaxReports, useModal } from '@/hooks';
import { EquifaxFilters } from '@/types';
import { EquifaxEnumsStatus } from '@/types/enums';
import { isKeywordPresent } from '@/utils';
import { FileOpenOutlined, FilterList, Sync } from '@mui/icons-material';
import {
  Box,
  Button,
  Chip,
  IconButton,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { format, isWithinInterval } from 'date-fns';
import { MouseEvent, useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export const EquifaxReportIndex = () => {
  const [reports, setReports] = useState<App.Equifax.Data.EquifaxReportData[]>([]);
  const [anchorEl, setAnchorEl] = useState<HTMLElement>();
  const [searchTerm, setSearchTerm] = useState('');
  const [blobFile, setBlobFile] = useState('');
  const [filters, setFilters] = useState<EquifaxFilters>({
    reportType: EQUIFAX_FILTER_REPORT_DEFAULT_VALUE,
    user: EQUIFAX_FILTER_USER_DEFAULT_VALUE,
    dateFrom: undefined,
    dateTo: undefined,
  });

  const navigate = useNavigate();
  const { data, status } = useEquifaxReports();
  const [open] = useModal(Modal.EquifaxReportFilterPopover);
  const downloadBlob = useDownloadBlob(blobFile, `equifax-reports-${format(new Date(), 'yyyyMMddss')}`);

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

  const handleChangeFilter = useCallback(
    (filters: EquifaxFilters) => {
      setFilters(filters);
    },
    [setFilters]
  );

  const handleDownload = useCallback(
    (id: string | null) => {
      if (id) {
        setBlobFile(id);
        downloadBlob();
      }
    },
    [downloadBlob, setBlobFile]
  );

  const isWithinReportType = useCallback(
    (report: App.Equifax.Data.EquifaxReportData) =>
      filters.reportType === EQUIFAX_FILTER_REPORT_DEFAULT_VALUE || filters.reportType === report.reportType,
    [filters]
  );

  const isWithinDateInterval = useCallback(
    (report: App.Equifax.Data.EquifaxReportData) => {
      if (!filters?.dateFrom || !filters?.dateTo) return true;
      const reportDate = report.createdAt;
      const startDate = filters.dateFrom;
      const endDate = filters.dateTo;
      return isWithinInterval(reportDate, { start: startDate, end: endDate });
    },
    [filters]
  );

  const filtered = useMemo(() => {
    const keyword = searchTerm.toLocaleLowerCase().trim();

    return reports.filter((d: App.Equifax.Data.EquifaxReportData) => {
      return isKeywordPresent(keyword, d.reportType) && isWithinDateInterval(d) && isWithinReportType(d);
    });
  }, [reports, searchTerm, isWithinReportType, isWithinDateInterval]);

  const filterCount = useMemo(() => {
    return Object.values(filters).filter((value) => {
      if (value === EQUIFAX_FILTER_REPORT_DEFAULT_VALUE || value === EQUIFAX_FILTER_USER_DEFAULT_VALUE) return false;
      return !!value;
    }).length;
  }, [filters]);

  useEffect(() => {
    if (status === LoadingStatus.Success) {
      setReports(data?.data.reverse() ?? []);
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
      <TableContainer sx={{ width: '100%', margin: 'auto', maxHeight: 'calc(100vh - 290px)' }}>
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
            {filtered.map((report) => (
              <TableRow key={report.id}>
                <TableCell onClick={() => navigate(`score-seeker/${report.id}`)}>
                  <Typography>{report.reportType}</Typography>
                </TableCell>
                <TableCell>
                  <Typography>{report.description}</Typography>
                </TableCell>
                <TableCell>
                  <Chip
                    icon={
                      report.status === EquifaxEnumsStatus.Running ? (
                        <Motion type="spin" animate={true}>
                          <Sync color="info" sx={{ display: 'block' }} />
                        </Motion>
                      ) : undefined
                    }
                    size="small"
                    variant={
                      report.status === EquifaxEnumsStatus.Running
                        ? 'info'
                        : report.status === EquifaxEnumsStatus.Failed
                          ? 'error'
                          : 'success'
                    }
                    label={report.status}
                  />
                </TableCell>
                <TableCell>
                  <Typography variant="small">{format(report.createdAt, DateFormat.DAY_MONTH_YEAR_TIME)}</Typography>
                </TableCell>
                <TableCell align="right">
                  {report.status === EquifaxEnumsStatus.Complete && (
                    <IconButton color="primary" size="small" onClick={() => handleDownload(report.equifaxId)}>
                      <FileOpenOutlined fontSize="small" />
                    </IconButton>
                  )}
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
      <EquifaxReportIndexFilter onChange={handleChangeFilter} anchorEl={anchorEl} filters={filters} users={[]} />
    </Stack>
  );
};
