import {
  EquifaxFilters,
  EquifaxReportIndexFilter,
  EquifaxReportStatus,
  EquifaxReportStatusData,
  EquifaxReportTypes,
  EquifaxUsers,
  Motion,
  SearchField,
} from '@/components';
import { LoadingStatus, Modal } from '@/constants';
import { useDownloadBlob, useEquifaxReport, useModal } from '@/hooks';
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

export const EquifaxReportIndex = () => {
  const [reports, setReports] = useState<EquifaxReportStatusData[]>([]);
  const [anchorEl, setAnchorEl] = useState<HTMLElement>();
  const [searchTerm, setSearchTerm] = useState('');
  const [blobFile, setBlobFile] = useState('');
  const [filters, setFilters] = useState<EquifaxFilters>({
    reportType: EquifaxReportTypes.AllReports,
    user: EquifaxUsers.AllUsers,
    dateFrom: undefined,
    dateTo: undefined,
  });

  const { data, status } = useEquifaxReport();
  const [open] = useModal(Modal.EquifaxReportFilterPopover);
  const downloadBlob = useDownloadBlob(blobFile, `equifax-report-${format(new Date(), 'yyyyMMddss')}`);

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
    (src: string) => {
      setBlobFile(src);
      downloadBlob();
    },
    [downloadBlob, setBlobFile]
  );

  const filtered = useMemo(() => {
    const keyword = searchTerm.toLocaleLowerCase().trim();

    return reports.filter((d) => {
      const hasKeyword = d.reportType.toLocaleLowerCase().includes(keyword);
      const withinReportType =
        filters.reportType === EquifaxReportTypes.AllReports ? true : filters.reportType === d.reportType;

      const withinInterval =
        filters?.dateFrom && filters?.dateTo
          ? isWithinInterval(new Date(d.date), { start: new Date(filters.dateFrom), end: new Date(filters.dateTo) })
          : true;

      return hasKeyword && withinInterval && withinReportType;
    });
  }, [reports, filters, searchTerm]);

  const filterCount = useMemo(() => {
    return Object.values(filters).filter((value) => {
      if (value === EquifaxReportTypes.AllReports || value === EquifaxUsers.AllUsers) return false;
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
                <TableCell>
                  <Typography>{report.reportType}</Typography>
                </TableCell>
                <TableCell>
                  <Typography>{report.description}</Typography>
                </TableCell>
                <TableCell>
                  <Chip
                    icon={
                      report.status === EquifaxReportStatus.Running ? (
                        <Motion type="spin" animate={true}>
                          <Sync color="info" sx={{ display: 'block' }} />
                        </Motion>
                      ) : undefined
                    }
                    size="small"
                    variant={
                      report.status === EquifaxReportStatus.Running
                        ? 'info'
                        : report.status === EquifaxReportStatus.Failed
                          ? 'error'
                          : 'success'
                    }
                    label={report.status}
                  />
                </TableCell>
                <TableCell>
                  <Typography variant="small">{report.date}</Typography>
                </TableCell>
                <TableCell align="right">
                  {report.file && (
                    <IconButton color="primary" size="small" onClick={() => handleDownload(report.file)}>
                      <FileOpenOutlined fontSize="small" />
                    </IconButton>
                  )}
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </TableContainer>
      <EquifaxReportIndexFilter onChange={handleChangeFilter} anchorEl={anchorEl} filters={filters} />
    </Stack>
  );
};
