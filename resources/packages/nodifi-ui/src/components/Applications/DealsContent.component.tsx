import EditOutlined from '@mui/icons-material/EditOutlined';
import { Stack, Tooltip, Typography } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { TypeOfCrmDealsEnumDealListView } from '@nodifi/types';
import { formatCurrency } from '@nodifi/utils';
import {
  type ColumnDef,
  type OnChangeFn,
  type RowSelectionState,
  type SortingState,
  type VisibilityState,
  createColumnHelper,
} from '@tanstack/react-table';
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
import { NodifiTableSearch, type ViewOption } from '../common/NodifiTable/NodifiTableSearch.component';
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
  view?: TypeOfCrmDealsEnumDealListView;
  onViewChange?: (view: TypeOfCrmDealsEnumDealListView) => void;
  viewOptions?: ViewOption<TypeOfCrmDealsEnumDealListView>[];
  columnVisibility?: VisibilityState;
  sorting?: SortingState;
  onSortingChange?: OnChangeFn<SortingState>;
}

export const DealsContent = ({
  data,
  isPending,
  isFetchingNextPage,
  hasNextPage,
  fetchNextPage,
  searchTerm,
  onSearchChange,
  searchable = false,
  view,
  onViewChange,
  viewOptions,
  columnVisibility,
  sorting = [],
  onSortingChange,
}: DealsContentProps) => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();

  const [rowSelection, setRowSelection] = useState<RowSelectionState>({});
  const [selectedApplications, setSelectedApplications] = useState<App.Data.Applications.ApplicationRowData[]>([]);
  const [selectedApplication, setSelectedApplication] = useState<App.Data.Applications.ApplicationRowData | null>(null);
  const [openChangeApplicationOwnerDialog] = useModal(Modal.ChangeApplicationOwnerDialog);
  const [openBulkEditApplicationsDialog] = useModal(Modal.BulkEditApplicationsDialog);
  const { mutate: duplicateApplication } = useDuplicateApplication();
  const { ref: inViewRef, inView } = useInView();

  const columnHelper = createColumnHelper<App.Data.Applications.ApplicationRowData>();

  const handleClickApplication = useCallback(
    (application: App.Data.Applications.ApplicationRowData) => navigate(`/applications/${application.guid}`),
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
          onSuccess: (data) => {
            addNotification({
              title: 'Application was successfully duplicated.',
              severity: 'success',
            });

            navigate(`/applications/${data.guid}`);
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
    [addNotification, duplicateApplication, navigate]
  );

  const handleBulkEditSuccess = useCallback(() => {
    setSelectedApplications([]);
    setRowSelection({});
  }, []);

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Data.Applications.ApplicationRowData, any>[]>(
    () => [
      createSelectionColumn(),
      columnHelper.accessor('enquiryReference', {
        header: 'Enquiry #',
        size: 120,
      }),
      columnHelper.accessor('name', {
        header: 'Deal Name',
        minSize: 256,
        enableSorting: true,
        meta: { textOverflow: true, isGrow: true },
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
        minSize: 128,
        meta: { textOverflow: true, isGrow: true },
      }),
      columnHelper.accessor('product', {
        header: 'Product',
        size: 160,
      }),
      columnHelper.accessor('statusStage', {
        header: 'Status & Stage',
        size: 300,
        enableSorting: true,
      }),
      columnHelper.accessor('lender', {
        header: 'Lender',
        size: 132,
        enableSorting: true,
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
      columnHelper.accessor('numberOfAttempts', {
        header: 'Attempts',
        size: 100,
        enableSorting: true,
        cell: ({ row }) => row.original.numberOfAttempts,
      }),
      columnHelper.accessor('enquiryAmount.value', {
        header: 'Enquiry Amount',
        size: 120,
        enableSorting: true,
        meta: { align: 'right' },
        cell: ({ row }) => {
          const value = row.original.enquiryAmount?.value;
          if (!value || value === '0') return '-';
          return formatCurrency(value, 0);
        },
      }),
      columnHelper.accessor('leadPurpose', {
        header: 'Lead Purpose',
        size: 140,
        enableSorting: true,
      }),
      columnHelper.accessor('latestNote', {
        id: 'latestNote',
        header: 'Latest Note',
        minSize: 150,
        meta: { textOverflow: true, isGrow: true },
        cell: ({ row }) => {
          const note = row.original.latestNote;
          if (!note?.heading) return null;

          const heading = note.heading.endsWith('.') ? note.heading : `${note.heading}.`;
          const displayText = note.body ? `${heading} ${note.body}` : heading;

          return (
            <Typography
              sx={{
                fontSize: '12px',
                display: '-webkit-box',
                WebkitLineClamp: 2,
                WebkitBoxOrient: 'vertical',
                overflow: 'hidden',
                textOverflow: 'ellipsis',
                whiteSpace: 'normal',
                lineHeight: 1.3,
              }}
            >
              {displayText}
            </Typography>
          );
        },
      }),
      columnHelper.accessor('requiredLoanAmount.value', {
        header: 'Required Amount',
        size: 120,
        meta: { align: 'right' },
        cell: ({ row }) => {
          const value = row.original.requiredLoanAmount?.value;
          if (!value || value === '0') return '-';
          return formatCurrency(value, 0);
        },
      }),
      columnHelper.accessor('totalCommissionExGst.value', {
        header: 'Commission ex GST',
        size: 140,
        enableSorting: true,
        meta: { align: 'right' },
        cell: ({ row }) => {
          const value = row.original.totalCommissionExGst?.value;
          if (!value || value === '0') return '-';
          return formatCurrency(value, 0);
        },
      }),
      columnHelper.accessor('settlementDate', {
        header: 'Settlement Date',
        size: 130,
        enableSorting: true,
        cell: ({ row }) => (
          <Typography variant="small" noWrap>
            {row.original.settlementDate ? format(row.original.settlementDate, DateFormat.DAY_MONTH_YEAR) : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('state', {
        header: 'State',
        size: 100,
        enableSorting: true,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Created',
        size: 120,
        enableSorting: true,
        cell: ({ row }) => (
          <Typography variant="small" noWrap>
            {row.original.createdAt ? format(row.original.createdAt, DateFormat.DAY_MONTH_YEAR) : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated',
        size: 120,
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
            viewOptions={viewOptions}
          />
        )}

        <NodifiTable
          data={data}
          columns={columns}
          isLoading={isPending}
          isFetchingNextPage={isFetchingNextPage}
          getRowId={(row) => row.guid}
          rowSelectionState={rowSelection}
          onRowSelectionStateChange={setRowSelection}
          onChangeSelectedRows={setSelectedApplications}
          onScrollEnd={inViewRef}
          scrollResetKey={view}
          columnVisibility={columnVisibility}
          rowConfig={{
            onClickRow: (row: App.Data.Applications.ApplicationRowData) =>
              navigate(paths.applications.application.href(row.guid)),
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
              },
            }}
            itemsSelected={selectedApplications.length}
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
