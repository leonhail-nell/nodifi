import {
  Button,
  Chip,
  CircularProgress,
  FormControlLabel,
  Stack,
  Switch,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TablePagination,
  TableRow,
  Tooltip,
  Typography,
  useMediaQuery,
} from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsListStatus, TypeOfEnumsApplicationsListStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { memo, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router';
import { DateFormat, Modal, PageRowDefault } from '../../constants';
import { useApplications, useDebounce, useDuplicateApplication, useFeatureAccess, useModal } from '../../hooks';
import { ApplicationFilter, DefaultApplicationFilters, SortableFields } from '../../hooks/useApplications';
import { useNotifications } from '../../providers';
import { Order } from '../../types';
import { ActionsMenu } from '../common/ActionsMenu.component';
import { CoPilotIcon } from '../common/Icons/CoPilotIcon.component';
import { LenderLogo } from '../common/LenderLogo.component';
import { SortableHeadCell, SortableTableHead } from '../common/SortableTableHead.component';
import { SearchField } from '../Forms/SearchField.component';
import { ApplicationFilters } from './ApplicationFilters.component';
import { ChangeApplicationOwnerDialog } from './ChangeApplicationOwnerDialog.component';

type ApplicationActionsProps = {
  title: string;
  onClick: (application: App.Data.Applications.ApplicationRowData) => void;
};

const ApplicationRow = memo(
  ({
    application,
    actions,
    onRowClick,
  }: {
    application: App.Data.Applications.ApplicationRowData;
    actions: ApplicationActionsProps[];
    onRowClick: (application: App.Data.Applications.ApplicationRowData) => void;
  }) => {
    const wrappedApplicationActions = actions.map((action) => ({
      title: action.title,
      onClick: () => action.onClick(application),
    }));

    return (
      <TableRow onClick={() => onRowClick(application)}>
        <TableCell sx={{ maxWidth: 250 }}>
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            {application.isCoPilot && (
              <Tooltip title={'Co-Pilot Application'} placement={'top'}>
                <CoPilotIcon />
              </Tooltip>
            )}
            <Typography noWrap>{application.name}</Typography>
          </Stack>
        </TableCell>
        <TableCell sx={{ maxWidth: 150 }}>
          <Typography noWrap>{application.owner?.name}</Typography>
        </TableCell>
        <TableCell>{application.product}</TableCell>
        <TableCell>{application.statusStage}</TableCell>
        <TableCell>
          <Stack direction={'row'} alignItems={'center'}>
            {application.lender && (
              <LenderLogo slug={application.lender.slug} name={application.lender.name} maxWidth={100} maxHeight={20} />
            )}
          </Stack>
        </TableCell>
        <TableCell align={'right'}>{application.requiredLoanAmount.currency}</TableCell>
        <TableCell>{application.createdAt ? format(application.createdAt, DateFormat.DAY_MONTH_YEAR) : ''}</TableCell>
        <TableCell>{application.updatedAt ? format(application.updatedAt, DateFormat.DAY_MONTH_YEAR) : ''}</TableCell>
        <TableCell size={'small'} width={60}>
          <ActionsMenu actions={wrappedApplicationActions} />
        </TableCell>
      </TableRow>
    );
  }
);

const SearchAdornment = memo(
  ({
    total,
    onClick,
    isLoading = false,
    onChangeFilters,
    onClearFilters,
    filter,
    showUserFilter = false,
  }: {
    total?: number;
    isLoading: boolean;
    onClick: () => void;
    onChangeFilters: (data: ApplicationFilter) => void;
    onClearFilters: () => void;
    filter: ApplicationFilter;
    showUserFilter?: boolean;
  }) => (
    <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
      <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
        <Typography variant="small" noWrap>
          {total} {total === 1 ? 'Result' : 'Results'}
        </Typography>
        <ApplicationFilters
          filter={filter}
          onChange={onChangeFilters}
          onClear={onClearFilters}
          showUserFilter={showUserFilter}
        />
      </Stack>
      <Button data-testid={'search-abn-button'} variant={'light'} onClick={() => onClick()} loading={isLoading}>
        Search
      </Button>
    </Stack>
  )
);

export const ApplicationsList = ({
  searchable = false,
  statusChips = false,
}: {
  searchable: boolean;
  statusChips: boolean;
}) => {
  const { currentUser, isAccessible } = useFeatureAccess();
  const navigate = useNavigate();
  const { mutate: duplicateApplication } = useDuplicateApplication();
  const { addNotification } = useNotifications();
  const [openChangeApplicationOwnerDialog] = useModal(Modal.ChangeApplicationOwnerDialog);
  const [selectedApplication, setSelectedApplication] = useState<App.Data.Applications.ApplicationRowData | null>(null);
  const [order, setOrder] = useState<Order>('asc');
  const [orderKey, setOrderKey] = useState<SortableFields>('created_at');

  const handleClickApplication = useCallback(
    (application: App.Data.Applications.ApplicationRowData) => navigate(`/v2/applications/${application.guid}`),
    [navigate]
  );

  const handleChangeAssignee = useCallback(
    (application: App.Data.Applications.ApplicationRowData) => {
      setSelectedApplication(application);
      openChangeApplicationOwnerDialog();
    },
    [openChangeApplicationOwnerDialog]
  );

  const handleDuplicateApplication = useCallback(
    (application: App.Data.Applications.ApplicationRowData) => {
      duplicateApplication(
        { application: application.guid },
        {
          onSuccess: () => {
            addNotification({
              title: 'Application was successfully duplicated.',
              severity: 'success',
            });
          },
          onError: () => {
            addNotification({
              title: 'Error updating application owner.',
              severity: 'error',
            });
          },
        }
      );
    },
    [addNotification, duplicateApplication]
  );

  const applicationActions = useMemo(() => {
    return [
      {
        title: 'View',
        onClick: handleClickApplication,
      },
      {
        title: 'Change Assignee',
        onClick: handleChangeAssignee,
      },
      {
        title: 'Duplicate',
        onClick: handleDuplicateApplication,
      },
    ];
  }, [handleClickApplication, handleChangeAssignee, handleDuplicateApplication]);

  const [page, setPage] = useState(1);
  const [searchValue, setSearchValue] = useState('');
  const [filters, setFilters] = useState<ApplicationFilter>({
    ...DefaultApplicationFilters,
  });
  const debouncedFilters = useDebounce<ApplicationFilter>(filters, 400);
  const [searchTerm, setSearchTerm] = useState('');
  const [rowsPerPage, setRowsPerPage] = useState(PageRowDefault);
  const { data, total, perPage, hasNextPage, hasPreviousPage, isLoading } = useApplications(page, rowsPerPage, {
    filters: debouncedFilters,
    searchTerm,
    order,
    orderKey,
  });

  const isStatusActive = useCallback(
    (status: TypeOfEnumsApplicationsListStatus) => [...(filters.statuses?.value || [])].includes(status),
    [filters.statuses?.value]
  );

  const filteredStatuses = useCallback((statuses: string[] = []): string[] => {
    if (statuses.includes(EnumsApplicationsListStatus.New)) {
      return [...statuses, EnumsApplicationsListStatus.Draft];
    }

    return statuses.filter((status) => status !== EnumsApplicationsListStatus.Draft);
  }, []);

  const handleChipClick = useCallback(
    (status: TypeOfEnumsApplicationsListStatus) => {
      setFilters((prevFilters) => {
        setPage(1);

        const newStatuses = prevFilters.statuses?.value?.includes(status)
          ? [...(prevFilters.statuses?.value || [])].filter((s) => s !== status)
          : [...(prevFilters.statuses?.value || []), status];

        return {
          ...prevFilters,
          statuses: {
            ...prevFilters.statuses,
            value: filteredStatuses(newStatuses),
            active: newStatuses.length > 0,
          },
        };
      });
    },
    [filteredStatuses]
  );

  const handleOwnerToggle = useCallback(() => {
    setFilters((prevFilters) => {
      setPage(1);

      const currentUserId = currentUser?.user?.id || '';
      const newOwner = prevFilters.ownerUserFilter?.value?.includes(currentUserId)
        ? [...(prevFilters.ownerUserFilter?.value || [])].filter((s) => s !== currentUserId)
        : [...(prevFilters.ownerUserFilter?.value || []), currentUserId];

      return {
        ...prevFilters,
        ownerUserFilter: {
          ...prevFilters.ownerUserFilter,
          value: newOwner,
          active: newOwner.length > 0,
        },
      };
    });
  }, [currentUser?.user?.id]);

  const handleClear = useCallback(() => {
    setPage(1);
    setFilters((prevFilter) => ({
      ...prevFilter,
      ...DefaultApplicationFilters,
    }));
  }, []);

  const handleChangeFilter = useCallback(
    (data: ApplicationFilter) => {
      setPage(1);
      setFilters((prevFilter) => ({
        ...prevFilter,
        ...data,
        statuses: {
          ...data.statuses,
          value: filteredStatuses(data.statuses?.value || []),
        },
      }));
    },
    [setFilters, filteredStatuses]
  );

  const handleRequestSort = (_event: React.MouseEvent<unknown>, property: SortableFields) => {
    const sortField = property;
    const isAsc = orderKey === sortField && order === 'asc';
    setOrder(isAsc ? 'desc' : 'asc');
    setOrderKey(sortField);
  };

  const hasOwner = useMemo(
    () => filters.ownerUserFilter?.value?.includes(currentUser?.user?.id ?? '') || false,
    [currentUser?.user?.id, filters.ownerUserFilter?.value]
  );

  const applicationStatusChipOptions = useMemo(
    () => Object.values(EnumsApplicationsListStatus).filter((status) => status !== EnumsApplicationsListStatus.Draft),
    []
  );

  const isDesktop = useMediaQuery((theme) => theme.breakpoints.up('md'));

  const headCells: SortableHeadCell<SortableFields>[] = [
    {
      label: 'App Name',
    },
    {
      label: 'Assigned To',
    },
    {
      label: 'Product',
      props: { sx: { minWidth: 200 } },
    },
    {
      label: 'Status & Stage',
      props: { sx: { minWidth: 250 } },
    },
    {
      label: 'Lender',
      props: { sx: { minWidth: 150 } },
    },
    {
      label: 'Required Amount',
      props: { align: 'right', sx: { minWidth: 150 } },
    },
    {
      id: 'created_at',
      label: 'Created',
      sortable: true,
    },
    {
      id: 'updated_at',
      label: 'Updated',
      sortable: true,
    },
    {
      label: '',
    },
  ];

  return (
    <>
      {searchable && (
        <SearchField
          onSearch={(text) => setSearchValue(text)}
          onKeyDown={(e) => e.key === 'Enter' && setSearchTerm(searchValue.trim())}
          endInputAdornment={
            <SearchAdornment
              total={data?.meta?.total}
              filter={filters}
              onChangeFilters={handleChangeFilter}
              onClearFilters={handleClear}
              onClick={() => setSearchTerm(searchValue.trim())}
              isLoading={isLoading}
              showUserFilter={isAccessible('canSelectAppOwnerOthers')}
            />
          }
        />
      )}
      <Stack
        direction={{ xs: 'column', sm: 'row' }}
        spacing={1}
        justifyContent={'space-between'}
        alignItems={'flex-start'}
        py={2}
      >
        {statusChips && (
          <Stack direction={'row'} spacing={1} sx={{ width: '100%', flexWrap: 'wrap' }}>
            {applicationStatusChipOptions.map((status: TypeOfEnumsApplicationsListStatus) => (
              <Chip
                key={`${status}-chip`}
                component={'div'}
                label={t(`status.${status}`, { ns: 'applications' })}
                sx={(theme) => ({
                  backgroundColor: isStatusActive(status) ? theme.palette.primary.main : theme.palette.primary.lighter,
                  color: isStatusActive(status) ? theme.palette.primary.contrastText : theme.palette.primary.main,
                  '&:hover': {
                    backgroundColor: theme.palette.primary.main,
                    color: theme.palette.primary.contrastText,
                  },
                })}
                onClick={() => handleChipClick(status)}
                clickable
              />
            ))}
          </Stack>
        )}
        {isAccessible('canSelectAppOwnerOthers') && (
          <FormControlLabel
            control={<Switch onChange={handleOwnerToggle} checked={hasOwner} />}
            label={'My Apps'}
            sx={{ whiteSpace: 'nowrap' }}
          />
        )}
      </Stack>

      <TableContainer sx={{ flex: 1, maxHeight: { xs: '60vh', md: '70vh' } }}>
        <Table data-testid="application-list-table" stickyHeader>
          <SortableTableHead
            order={order}
            orderKey={orderKey}
            onRequestSort={handleRequestSort}
            headCells={headCells}
            selectable={false}
          />
          <TableBody>
            {isLoading ? (
              <TableRow key={'loading-row'}>
                <TableCell colSpan={9}>
                  <Stack direction={'row'} alignItems={'center'} justifyContent={'center'} width={'100%'} p={1}>
                    <CircularProgress />
                  </Stack>
                </TableCell>
              </TableRow>
            ) : data?.data.length === 0 ? (
              <TableRow key={'no-data-row'}>
                <TableCell colSpan={9}>
                  <Stack direction={'row'} spacing={2} alignItems={'center'} width={'100%'} p={1}>
                    <Typography>No applications found</Typography>
                  </Stack>
                </TableCell>
              </TableRow>
            ) : (
              data?.data.map((application) => (
                <ApplicationRow
                  key={application.guid}
                  application={application}
                  actions={applicationActions}
                  onRowClick={handleClickApplication}
                />
              ))
            )}
          </TableBody>
        </Table>
      </TableContainer>
      <TablePagination
        count={total}
        page={page - 1}
        component="div"
        onPageChange={(_, page: number) => setPage(page + 1)}
        onRowsPerPageChange={(event) => setRowsPerPage(Number(event.target.value))}
        rowsPerPage={perPage}
        showFirstButton={isDesktop}
        showLastButton={isDesktop}
        sx={{ borderTop: '1px solid', borderColor: 'grey.300' }}
        slotProps={{
          actions: {
            nextButton: {
              disabled: !hasNextPage,
            },
            previousButton: {
              disabled: !hasPreviousPage,
            },
          },
        }}
      />

      <ChangeApplicationOwnerDialog
        application={selectedApplication?.guid || ''}
        ownerId={selectedApplication?.owner?.id || ''}
      />
    </>
  );
};
