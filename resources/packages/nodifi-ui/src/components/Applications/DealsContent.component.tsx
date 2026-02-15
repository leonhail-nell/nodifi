import EditOutlined from '@mui/icons-material/EditOutlined';
import { Stack, Tooltip, Typography } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { TypeOfCrmEnumsListViewOption } from '@nodifi/types';
import { type ColumnDef, type OnChangeFn, type SortingState, createColumnHelper } from '@tanstack/react-table';
import { format } from 'date-fns/format';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useInView } from 'react-intersection-observer';
import { useNavigate } from 'react-router';
import { DateFormat, Modal } from '../../constants';
import { useDuplicateApplication } from '../../hooks/Applications/useDuplicateApplication';
import { useModal } from '../../hooks/useModal';
import { useNotifications } from '../../providers';
import { ChangeApplicationOwnerDialog } from '../Applications/ChangeApplicationOwnerDialog.component';
import { CoPilotIcon } from '../common/Icons/CoPilotIcon.component';
import { LenderLogo } from '../common/LenderLogo.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { createSelectionColumn } from '../common/NodifiTable/helpers/createSelectionColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';
import { NodifiTableSearch } from '../common/NodifiTable/NodifiTableSearch.component';
import { TableActions } from '../common/TableActions.component';
import { BulkEditApplicationsDialog } from './BulkEditApplicationsDialog.component';

interface DealsContentProps {
  data: App.Data.Applications.ApplicationRowData[];
  total: number;
  isPending: boolean;
  isFetching: boolean;
  isFetchingNextPage: boolean;
  hasNextPage: boolean;
  fetchNextPage: () => void;
  searchTerm: string;
  onSearchChange: (term: string) => void;
  searchable?: boolean;
  view?: TypeOfCrmEnumsListViewOption;
  onViewChange?: (view: TypeOfCrmEnumsListViewOption) => void;
  sorting?: SortingState;
  onSortingChange?: OnChangeFn<SortingState>;
}

export const DealsContent = ({
  data,
  total,
  isPending,
  isFetchingNextPage,
  hasNextPage,
  fetchNextPage,
  searchTerm,
  onSearchChange,
  searchable = false,
  view,
  onViewChange,
  sorting = [],
  onSortingChange,
}: DealsContentProps) => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const [selectAll, setSelectAll] = useState(false);
  const [selectedApplications, setSelectedApplications] = useState<App.Data.Applications.ApplicationRowData[]>([]);
  const [selectedApplication, setSelectedApplication] = useState<App.Data.Applications.ApplicationRowData | null>(null);
  const [openChangeApplicationOwnerDialog] = useModal(Modal.ChangeApplicationOwnerDialog);
  const [openBulkEditApplicationsDialog] = useModal(Modal.BulkEditApplicationsDialog);
  const { mutate: duplicateApplication } = useDuplicateApplication();
  const { ref: inViewRef, inView } = useInView();

  const columnHelper = createColumnHelper<App.Data.Applications.ApplicationRowData>();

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

  const handleBulkEditSuccess = useCallback(() => {
    setSelectedApplications([]);
    setSelectAll(false);
  }, []);

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Data.Applications.ApplicationRowData, any>[]>(
    () => [
      createSelectionColumn(),
      columnHelper.accessor('name', {
        header: 'Application Name',
        minSize: 200,
        maxSize: 400,
        enableSorting: true,
        meta: { textOverflow: true },
        cell: ({ row }) => (
          <Stack direction={'row'} spacing={1} alignItems={'center'}>
            {row.original.isCoPilot && (
              <Tooltip title={'Co-Pilot Deal'} placement={'top'}>
                <CoPilotIcon />
              </Tooltip>
            )}
            {row.original.name}
          </Stack>
        ),
      }),
      columnHelper.accessor('owner.name', {
        header: 'Assigned To',
        size: 150,
      }),
      columnHelper.accessor('product', {
        header: 'Product',
        size: 160,
      }),
      columnHelper.accessor('statusStage', {
        header: 'Status',
        size: 200,
      }),
      columnHelper.accessor('lender', {
        header: 'Lender',
        size: 100,
        cell: ({ row }) => (
          <Stack direction={'row'} alignItems={'center'}>
            {row.original.lender && (
              <LenderLogo
                slug={row.original.lender.slug}
                name={row.original.lender.name}
                maxWidth={100}
                maxHeight={20}
              />
            )}
          </Stack>
        ),
      }),
      columnHelper.accessor('requiredLoanAmount.currency', {
        header: 'Required Amount',
        size: 150,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Created',
        size: 100,
        enableSorting: true,
        cell: ({ row }) => (
          <Typography variant="small" noWrap>
            {row.original.createdAt ? format(row.original.createdAt, DateFormat.DAY_MONTH_YEAR) : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated',
        size: 100,
        enableSorting: true,
        cell: ({ row }) => (
          <Typography variant="small" noWrap>
            {row.original.updatedAt ? format(row.original.updatedAt, DateFormat.DAY_MONTH_YEAR) : '-'}
          </Typography>
        ),
      }),
      createActionsDisplayColumn({
        getMenuItems: (deal) => [
          {
            title: 'View',
            onClick: () => handleClickApplication(deal),
          },
          {
            title: 'Change Assignee',
            onClick: () => handleChangeAssignee(deal),
          },
          {
            title: 'Duplicate',
            onClick: () => handleDuplicateApplication(deal),
          },
        ],
      }),
    ],
    [columnHelper, handleChangeAssignee, handleClickApplication, handleDuplicateApplication]
  );

  const handleSearch = useCallback(
    (term?: string) => {
      if (term !== undefined) {
        onSearchChange(term);
      }
    },
    [onSearchChange]
  );

  useEffect(() => {
    if (inView && hasNextPage && !isFetchingNextPage) {
      fetchNextPage();
    }
  }, [inView, hasNextPage, isFetchingNextPage, fetchNextPage]);

  return (
    <Stack direction={'row'} height={'100%'}>
      <Stack direction={'column'} flexGrow={1} height={'100%'} minWidth={0}>
        {searchable && (
          <NodifiTableSearch
            searchTerm={searchTerm}
            onChange={onSearchChange}
            onSearch={handleSearch}
            view={view}
            onViewChange={onViewChange}
          />
        )}

        <NodifiTable
          data={data}
          columns={columns}
          isLoading={isPending}
          isFetchingNextPage={isFetchingNextPage}
          isSelectAll={selectAll}
          onChangeSelectedRows={setSelectedApplications}
          onScrollEnd={inViewRef}
          scrollResetKey={view}
          rowConfig={{
            onClickRow: (row: App.Data.Applications.ApplicationRowData) =>
              navigate(paths.applications.application.summary.href(row.guid)),
          }}
          {...(onSortingChange && {
            sortingConfig: {
              sorting,
              onSortingChange,
            },
          })}
        />

        {selectedApplications.length > 0 && (
          <TableActions
            primaryAction={{
              text: 'Edit',
              onClick: openBulkEditApplicationsDialog,
              buttonProps: {
                variant: 'light',
                color: 'primary',
                startIcon: <EditOutlined />,
                disabled: selectedApplications.length === 0,
              },
            }}
            itemsSelected={selectedApplications.length}
            selectAllAction={{
              text: `${total === selectedApplications.length ? 'Unselect' : 'Select'} all ${total} items`,
              buttonProps: { variant: 'text', color: 'primary', disabled: total === 0 },
              onClick: () => setSelectAll(!selectAll),
            }}
          />
        )}

        <ChangeApplicationOwnerDialog
          application={selectedApplication?.guid || ''}
          ownerId={selectedApplication?.owner?.id || ''}
        />
        <BulkEditApplicationsDialog applications={selectedApplications} onSuccess={handleBulkEditSuccess} />
      </Stack>
    </Stack>
  );
};
