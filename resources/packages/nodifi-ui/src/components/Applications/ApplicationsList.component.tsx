import {
  Box,
  Button,
  Chip,
  CircularProgress,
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
import { t } from '@nodifi/i18n';
import { EnumsApplicationsListStatus, TypeOfEnumsApplicationsListStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { memo, useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { DateFormat, Modal } from '../../constants';
import { useApplications, useDuplicateApplication, useModal } from '../../hooks';
import { ApplicationFilter } from '../../hooks/useApplications';
import { useNotifications } from '../../providers';
import { ActionsMenu } from '../common/ActionsMenu.component';
import { LenderLogo } from '../common/LenderLogo.component';
import { SearchField } from '../Forms/SearchField.component';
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
      <>
        <TableRow key={application.guid} onClick={() => onRowClick(application)}>
          <TableCell>
            <Stack direction={'row'} spacing={1} alignItems={'center'}>
              {application.isCoPilot && (
                <Box
                  component={'img'}
                  maxWidth={16}
                  maxHeight={16}
                  src={`${import.meta.env.VITE_S3_URL}/img/copilot-icon.svg`}
                />
              )}
              {application.name}
            </Stack>
          </TableCell>
          <TableCell>{application.owner?.name}</TableCell>
          <TableCell>{application.product}</TableCell>
          <TableCell>{application.statusStage}</TableCell>
          <TableCell>
            <LenderLogo
              slug={application.lender?.slug}
              name={application.lender?.name}
              maxWidth={100}
              maxHeight={100}
            />
          </TableCell>
          <TableCell align={'right'}>{application.requiredLoanAmount.currency}</TableCell>
          <TableCell>{application.createdAt ? format(application.createdAt, DateFormat.DAY_MONTH_YEAR) : ''}</TableCell>
          <TableCell>{application.updatedAt ? format(application.updatedAt, DateFormat.DAY_MONTH_YEAR) : ''}</TableCell>
          <TableCell size={'small'} width={60}>
            <ActionsMenu actions={wrappedApplicationActions} />
          </TableCell>
        </TableRow>
      </>
    );
  }
);

const SearchAdornment = memo(
  ({ total, onClick, isLoading = false }: { total?: number; isLoading: boolean; onClick: () => void }) => (
    <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
      <Stack direction="row" spacing={1} alignItems={'center'} justifyContent="space-between">
        <Typography variant="small" noWrap>
          {total} {total === 1 ? 'Result' : 'Results'}
        </Typography>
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
  const DefaultApplicationFilters: ApplicationFilter = {
    statuses: {
      value: [],
      active: false,
    },
  };

  const navigate = useNavigate();
  const { mutate: duplicateApplication } = useDuplicateApplication();
  const { addNotification } = useNotifications();
  const [openChangeApplicationOwnerDialog] = useModal(Modal.ChangeApplicationOwnerDialog);
  const [selectedApplication, setSelectedApplication] = useState<App.Data.Applications.ApplicationRowData | null>(null);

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
  const [searchTerm, setSearchTerm] = useState('');
  const [rowsPerPage, setRowsPerPage] = useState(100);
  const { data, total, perPage, hasNextPage, hasPreviousPage, isLoading } = useApplications(page, rowsPerPage, {
    filters,
    searchTerm,
  });

  const isStatusActive = useCallback(
    (status: TypeOfEnumsApplicationsListStatus) => [...(filters.statuses?.value || [])].includes(status),
    [filters.statuses?.value]
  );

  const handleChipClick = useCallback((status: TypeOfEnumsApplicationsListStatus) => {
    setFilters((prevFilters) => {
      const newStatuses = prevFilters.statuses?.value?.includes(status)
        ? [...(prevFilters.statuses?.value || [])].filter((s) => s !== status)
        : [...(prevFilters.statuses?.value || []), status];

      return {
        ...prevFilters,
        statuses: {
          ...prevFilters.statuses,
          value: newStatuses,
          active: true,
        },
      };
    });
  }, []);

  return (
    <>
      {searchable && (
        <SearchField
          onSearch={(text) => setSearchValue(text)}
          onKeyDown={(e) => e.key === 'Enter' && setSearchTerm(searchValue.trim())}
          endInputAdornment={
            <SearchAdornment
              total={data?.meta?.total}
              onClick={() => setSearchTerm(searchValue.trim())}
              isLoading={isLoading}
            />
          }
        />
      )}

      {statusChips && (
        <Stack direction="row" spacing={1} py={2} sx={{ width: '100%', overflowX: 'auto' }}>
          {Object.values(EnumsApplicationsListStatus).map((status: TypeOfEnumsApplicationsListStatus) => (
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

      <TableContainer sx={{ flex: 1 }}>
        <Table data-testid="creditPaper-table" stickyHeader>
          <TableHead>
            <TableRow>
              <TableCell width={282}>App Name</TableCell>
              <TableCell>Assigned To</TableCell>
              <TableCell>Product</TableCell>
              <TableCell>Status & Stage</TableCell>
              <TableCell>Lender</TableCell>
              <TableCell align="right">Required Amount</TableCell>
              <TableCell>Created</TableCell>
              <TableCell>Updated</TableCell>
              <TableCell />
            </TableRow>
          </TableHead>
          <TableBody>
            {isLoading ? (
              <TableRow>
                <TableCell colSpan={9}>
                  <Stack direction={'row'} alignItems={'center'} justifyContent={'center'} width={'100%'} p={1}>
                    <CircularProgress />
                  </Stack>
                </TableCell>
              </TableRow>
            ) : data?.data.length === 0 ? (
              <TableRow>
                <TableCell colSpan={9}>
                  <Stack direction={'row'} spacing={2} alignItems={'center'} width={'100%'} p={1}>
                    <Typography>No applications found</Typography>
                  </Stack>
                </TableCell>
              </TableRow>
            ) : (
              data?.data.map((application) => (
                <ApplicationRow
                  application={application}
                  actions={applicationActions}
                  onRowClick={handleClickApplication}
                />
              ))
            )}
          </TableBody>
        </Table>
        <TablePagination
          count={total}
          page={page - 1}
          component="div"
          onPageChange={(_, page: number) => setPage(page + 1)}
          onRowsPerPageChange={(event) => setRowsPerPage(Number(event.target.value))}
          rowsPerPage={perPage}
          showFirstButton
          showLastButton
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
      </TableContainer>

      <ChangeApplicationOwnerDialog
        application={selectedApplication?.guid || ''}
        ownerId={selectedApplication?.owner?.id || ''}
      />
    </>
  );
};
