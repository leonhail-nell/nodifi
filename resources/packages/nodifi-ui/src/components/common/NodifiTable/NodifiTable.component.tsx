import ExpandLessIcon from '@mui/icons-material/ExpandLess';
import ExpandMoreIcon from '@mui/icons-material/ExpandMore';
import {
  Box,
  CircularProgress,
  IconButton,
  styled,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableFooter,
  TableHead,
  TableProps,
  TableRow,
  TableSortLabel,
} from '@mui/material';
import { visuallyHidden } from '@mui/utils';
import {
  ColumnDef,
  ExpandedState,
  flexRender,
  getCoreRowModel,
  getExpandedRowModel,
  getGroupedRowModel,
  OnChangeFn,
  Row,
  RowSelectionState,
  SortingState,
  useReactTable,
} from '@tanstack/react-table';
import { ReactNode, useCallback, useEffect, useLayoutEffect, useMemo, useRef, useState } from 'react';
import { useWindowSize } from '../../../hooks';
import { calculateTableSizing } from './helpers/calculateTableSizing';
import { ACTION_COLUMN_ID } from './helpers/createActionDisplayColumn';
import { ACTIONS_COLUMN_ID } from './helpers/createActionsDisplayColumn';
import { SELECTION_COLUMN_ID } from './helpers/createSelectionColumn';

const SUB_ROW_EXPAND_COLUMN_WIDTH = 40;

const StyledHeaderCell = styled(TableCell, {
  shouldForwardProp: (prop) =>
    prop !== 'noPadding' &&
    prop !== 'reducedPadding' &&
    prop !== 'hasTextOverflow' &&
    prop !== 'cellWidth' &&
    prop !== 'cellAlign' &&
    prop !== 'isSortable' &&
    prop !== 'isSorted',
})<{
  noPadding?: boolean;
  reducedPadding?: boolean;
  hasTextOverflow?: boolean;
  cellWidth?: number;
  cellAlign?: 'left' | 'right' | 'center';
  isSortable?: boolean;
  isSorted?: boolean;
}>(({ noPadding, reducedPadding, hasTextOverflow, cellWidth, cellAlign, isSortable, isSorted }) => ({
  cursor: isSortable ? 'pointer' : 'auto',
  ...(!isSorted && {
    '& .MuiTableSortLabel-icon': { display: 'none' },
  }),
  width: cellWidth,
  textAlign: cellAlign,
  paddingLeft: '12px',
  paddingRight: '12px',
  ...(noPadding && {
    paddingTop: '0px !important',
    paddingBottom: '0px !important',
    paddingLeft: '0px',
    paddingRight: '0px',
  }),
  ...(reducedPadding && {
    paddingTop: '6px !important',
    paddingBottom: '6px !important',
  }),
  ...(hasTextOverflow && {
    textWrap: 'nowrap',
    textOverflow: 'ellipsis',
    overflow: 'hidden',
  }),
}));

const StyledBodyRow = styled(TableRow, {
  shouldForwardProp: (prop) => prop !== 'hasClickHandler',
})<{
  hasClickHandler?: boolean;
}>(({ hasClickHandler }) => ({
  ...(!hasClickHandler && {
    cursor: 'auto',
    '&:hover': {
      background: 'none',
    },
  }),
}));

const StyledBodyCell = styled(TableCell, {
  shouldForwardProp: (prop) =>
    prop !== 'noPadding' &&
    prop !== 'reducedPadding' &&
    prop !== 'hasTextOverflow' &&
    prop !== 'hasClickHandler' &&
    prop !== 'cellWidth' &&
    prop !== 'cellAlign' &&
    prop !== 'isLastRow',
})<{
  noPadding?: boolean;
  reducedPadding?: boolean;
  hasTextOverflow?: boolean;
  hasClickHandler?: boolean;
  cellWidth?: number;
  cellAlign?: 'left' | 'right' | 'center';
  isLastRow?: boolean;
}>(({ noPadding, reducedPadding, hasTextOverflow, hasClickHandler, cellWidth, cellAlign, isLastRow }) => ({
  width: cellWidth,
  textAlign: cellAlign,
  paddingLeft: '12px',
  paddingRight: '12px',
  ...(!hasClickHandler && {
    '&:hover': {
      background: 'none',
    },
  }),
  ...(hasTextOverflow && {
    textWrap: 'nowrap',
    textOverflow: 'ellipsis',
    overflow: 'hidden',
  }),
  ...(noPadding && {
    paddingTop: '0px !important',
    paddingBottom: '0px !important',
    paddingLeft: '0px',
    paddingRight: '0px',
  }),
  ...(reducedPadding && {
    paddingTop: '6px !important',
    paddingBottom: '6px !important',
  }),
  ...(isLastRow && {
    borderBottom: 'none',
  }),
}));

const StyledExpandCell = styled(TableCell)({
  '&&': {
    width: SUB_ROW_EXPAND_COLUMN_WIDTH,
    paddingTop: 0,
    paddingBottom: 0,
    paddingLeft: '4px',
    paddingRight: '4px',
    textAlign: 'center',
  },
});

const StyledGroupRow = styled(TableRow)({
  backgroundColor: '#f5f5f5',
  '&:hover': {
    backgroundColor: '#eeeeee',
  },
});

const StyledFooterCell = styled(TableCell)(({ theme }) => ({
  '&.MuiTableCell-footer': {
    borderTop: `solid 1px ${theme.palette.grey[200]}`,
    borderBottom: 'none',
    backgroundColor: 'white',
    cursor: 'auto',
  },
}));

const StyledGroupCell = styled(TableCell)({
  fontWeight: 600,
  padding: '12px 16px',
});

const StyledLoadingOverlayCell = styled(TableCell, {
  shouldForwardProp: (prop) => prop !== 'colSpan',
})({
  position: 'absolute',
  top: 0,
  left: 0,
  right: 0,
  bottom: 0,
  minHeight: 80,
  display: 'flex',
  alignItems: 'center',
  justifyContent: 'center',
  backgroundColor: 'rgba(255, 255, 255, 0.75)',
  zIndex: 1,
  border: 'none',
});

declare module '@tanstack/react-table' {
  // eslint-disable-next-line @typescript-eslint/no-unused-vars
  interface ColumnMeta<TData, TValue> {
    align?: 'left' | 'right' | 'center';
    textOverflow?: boolean;
    isGrow?: boolean;
    widthPercentage?: number;
    noPadding?: boolean;
    reducedPadding?: boolean;
  }
}

type GroupConfig = {
  id: string;
  name: string;
  // Will still show the group even if there is no data for it
  alwaysShow?: boolean;
};

type GroupingConfig<TData> = {
  columnIds: string[];
  expanded?: boolean;
  groupConfigs?: GroupConfig[];
  renderGroupRow?: (props: {
    row: Row<TData> | null;
    colSpan: number;
    groupValue: unknown;
    config: GroupConfig;
    leafRows: Row<TData>[];
  }) => ReactNode;
};

type SubRowConfig<TData> = {
  getSubRows: (originalRow: TData, index: number) => undefined | TData[];
  initiallyExpanded?: boolean;
};

type NodifiTableProps<TData> = {
  data: TData[];
  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  columns: ColumnDef<TData, any>[];
  showFooter?: boolean;
  fillHeight?: boolean;
  getRowId?: (row: TData) => string;
  rowSelectionState?: RowSelectionState;
  onRowSelectionStateChange?: OnChangeFn<RowSelectionState>;
  rowConfig?: {
    onClickRow?: (row: TData) => void;
  };
  subRowConfig?: SubRowConfig<TData>;
  groupingConfig?: GroupingConfig<TData>;
  onChangeSelectedRows?: (data: TData[]) => void;
  isLoading?: boolean;
  isFetchingNextPage?: boolean;
  isError?: boolean;
  onScrollEnd?: (element: HTMLTableRowElement | null) => void;
  slotProps?: {
    tableProps?: Omit<TableProps, 'stickyHeader'> & {
      ['data-testid']?: string;
    };
  };
  sortingConfig?: {
    sorting: SortingState;
    onSortingChange: OnChangeFn<SortingState>;
  };
  columnVisibility?: Record<string, boolean>;
  scrollResetKey?: string | number;
};

export const NodifiTable = <TData,>({
  data,
  slotProps,
  columns,
  rowConfig,
  subRowConfig,
  groupingConfig,
  onChangeSelectedRows,
  getRowId: getRowIdProp,
  rowSelectionState,
  onRowSelectionStateChange,
  isFetchingNextPage = false,
  isLoading = false,
  isError = false,
  showFooter = false,
  fillHeight = true,
  onScrollEnd,
  sortingConfig,
  columnVisibility,
  scrollResetKey,
}: NodifiTableProps<TData>) => {
  const tableContainerRef = useRef<HTMLDivElement>(null);
  const isInitialScrollReset = useRef(true);
  const windowDimensions = useWindowSize();

  const rowSelection = useMemo(() => rowSelectionState ?? {}, [rowSelectionState]);
  const setRowSelection = onRowSelectionStateChange ?? (() => {});

  const [subRowExpanded, setSubRowExpanded] = useState<ExpandedState>(subRowConfig?.initiallyExpanded ? true : {});

  const table = useReactTable<TData>({
    data,
    columns,
    defaultColumn: {
      size: 0,
      enableSorting: false,
    },
    ...(subRowConfig && { getSubRows: subRowConfig.getSubRows }),
    ...(getRowIdProp && { getRowId: (row) => getRowIdProp(row) }),
    state: {
      rowSelection,
      ...(groupingConfig && {
        grouping: groupingConfig.columnIds,
        ...(groupingConfig.expanded && { expanded: groupingConfig.expanded }),
      }),
      ...(subRowConfig && { expanded: subRowExpanded }),
      ...(sortingConfig && { sorting: sortingConfig.sorting }),
      ...(columnVisibility !== undefined && { columnVisibility }),
    },
    ...(subRowConfig && { onExpandedChange: setSubRowExpanded }),
    onRowSelectionChange: setRowSelection,
    ...(sortingConfig && { onSortingChange: sortingConfig.onSortingChange }),
    getCoreRowModel: getCoreRowModel(),
    ...(groupingConfig && {
      getGroupedRowModel: getGroupedRowModel(),
      getExpandedRowModel: getExpandedRowModel(),
    }),
    ...(subRowConfig && {
      getExpandedRowModel: getExpandedRowModel(),
    }),
    manualSorting: true,
    manualPagination: true,
    manualFiltering: true,
    enableMultiSort: false,
    groupedColumnMode: 'remove',
  });

  const isSelectOrActionColumn = useCallback((id?: string) => {
    if (id === SELECTION_COLUMN_ID || id === ACTIONS_COLUMN_ID || id === ACTION_COLUMN_ID) {
      return true;
    }
    return false;
  }, []);

  // Calculate which group values from labels doesn't have any data
  const emptyGroupValues = useMemo(() => {
    if (!groupingConfig?.groupConfigs || !groupingConfig.renderGroupRow) {
      return [];
    }

    const renderedGroupValues = new Set(
      table
        .getRowModel()
        .rows.filter((row) => row.getIsGrouped())
        .map((row) => row.getGroupingValue(row.groupingColumnId ?? ''))
    );

    return groupingConfig.groupConfigs.filter((label) => !renderedGroupValues.has(label.id));
  }, [groupingConfig, table]);

  useEffect(() => {
    if (isInitialScrollReset.current) {
      isInitialScrollReset.current = false;
      return;
    }
    tableContainerRef.current?.scrollTo({ top: 0 });
  }, [scrollResetKey]);

  useEffect(() => {
    if (rowSelection) {
      onChangeSelectedRows?.(table.getSelectedRowModel().flatRows.map((row) => row.original));
    }
  }, [table, rowSelection, onChangeSelectedRows]);

  useLayoutEffect(() => {
    const headers = table.getHeaderGroups().flatMap((headerGroup) => headerGroup.headers);
    const reservedWidth = subRowConfig ? SUB_ROW_EXPAND_COLUMN_WIDTH : 0;

    if (tableContainerRef.current) {
      const initialColumnSizing = calculateTableSizing(headers, tableContainerRef.current?.clientWidth, reservedWidth);

      table.setColumnSizing(initialColumnSizing);
    }

    const resizeObserver = new ResizeObserver((entries) => {
      const entry = entries[0];
      if (entry) {
        const initialColumnSizing = calculateTableSizing(headers, entry.contentRect.width, reservedWidth);
        table.setColumnSizing(initialColumnSizing);
      }
    });

    if (tableContainerRef.current) {
      resizeObserver.observe(tableContainerRef.current);
    }

    return () => {
      resizeObserver.disconnect();
    };
  }, [table, windowDimensions.width, subRowConfig, columnVisibility]);

  return (
    <TableContainer
      ref={tableContainerRef}
      sx={{ ...(fillHeight ? { flex: 1 } : {}), overflow: 'auto', position: 'relative' }}
    >
      <Table stickyHeader sx={{ minWidth: 500, tableLayout: 'fixed' }} {...slotProps?.tableProps}>
        <TableHead>
          {table.getHeaderGroups().map((headerGroup) => (
            <TableRow key={headerGroup.id}>
              {headerGroup.headers.map((header) => (
                <StyledHeaderCell
                  key={header.id}
                  colSpan={header.colSpan}
                  noPadding={
                    header.column.columnDef.id === SELECTION_COLUMN_ID ||
                    header.column.columnDef.id === ACTIONS_COLUMN_ID ||
                    header.column.columnDef.id === ACTION_COLUMN_ID
                  }
                  reducedPadding={header.column.columnDef.meta?.reducedPadding}
                  hasTextOverflow={header.column.columnDef.meta?.textOverflow}
                  cellWidth={header.column.getSize()}
                  cellAlign={header.column.columnDef.meta?.align}
                  isSortable={header.column.getCanSort()}
                  isSorted={!!header.column.getIsSorted()}
                >
                  {header.isPlaceholder ? null : header.column.getCanSort() ? (
                    <TableSortLabel
                      active={!!header.column.getIsSorted()}
                      direction={header.column.getIsSorted() || 'asc'}
                      onClick={header.column.getToggleSortingHandler()}
                    >
                      {flexRender(header.column.columnDef.header, header.getContext())}
                      {header.column.getIsSorted() ? (
                        <Box component="span" sx={visuallyHidden}>
                          {header.column.getIsSorted() === 'desc' ? 'sorted descending' : 'sorted ascending'}
                        </Box>
                      ) : null}
                    </TableSortLabel>
                  ) : (
                    <div>{flexRender(header.column.columnDef.header, header.getContext())}</div>
                  )}
                </StyledHeaderCell>
              ))}
              {subRowConfig && <StyledHeaderCell sx={{ width: SUB_ROW_EXPAND_COLUMN_WIDTH, padding: 0 }} />}
            </TableRow>
          ))}
        </TableHead>
        <TableBody sx={{ position: 'relative' }}>
          {table.getRowModel().rows.map((row, rowIndex, rows) => {
            if (row.getIsGrouped() && groupingConfig?.renderGroupRow) {
              const groupValue = row.getGroupingValue(row.groupingColumnId ?? '');
              const leafRows = row.getLeafRows();

              const config = groupingConfig.groupConfigs?.find((label) => label.id === groupValue) ?? {
                id: String(groupValue),
                name: String(groupValue),
              };

              return (
                <StyledGroupRow key={row.id}>
                  <StyledGroupCell colSpan={columns.length}>
                    {groupingConfig.renderGroupRow({
                      row,
                      colSpan: columns.length,
                      groupValue,
                      config,
                      leafRows,
                    })}
                  </StyledGroupCell>
                </StyledGroupRow>
              );
            }

            // Parent rows (have subRows) render with group styling and an expand/collapse button
            if (row.subRows.length > 0) {
              return (
                <StyledBodyRow key={row.id}>
                  {row.getVisibleCells().map((cell) => (
                    <StyledBodyCell
                      key={cell.id}
                      cellWidth={cell.column.getSize()}
                      cellAlign={cell.column.columnDef.meta?.align}
                      hasTextOverflow={cell.column.columnDef.meta?.textOverflow}
                      noPadding={cell.column.columnDef.meta?.noPadding}
                    >
                      {flexRender(cell.column.columnDef.cell, cell.getContext())}
                    </StyledBodyCell>
                  ))}
                  <StyledExpandCell>
                    <IconButton size="small" onClick={() => row.toggleExpanded()}>
                      {row.getIsExpanded() ? <ExpandLessIcon /> : <ExpandMoreIcon />}
                    </IconButton>
                  </StyledExpandCell>
                </StyledBodyRow>
              );
            }

            // Regular row rendering
            return (
              <StyledBodyRow key={row.id} hasClickHandler={!!rowConfig?.onClickRow}>
                {row.getVisibleCells().map((cell) => {
                  // Skip rendering cells for grouped columns
                  if (cell.getIsGrouped()) {
                    return null;
                  }

                  return (
                    <StyledBodyCell
                      key={cell.id}
                      onClick={() =>
                        isSelectOrActionColumn(cell.column.columnDef.id)
                          ? undefined
                          : rowConfig?.onClickRow?.(row.original)
                      }
                      noPadding={
                        cell.column.columnDef.id === SELECTION_COLUMN_ID ||
                        cell.column.columnDef.id === ACTIONS_COLUMN_ID ||
                        cell.column.columnDef.id === ACTION_COLUMN_ID ||
                        cell.column.columnDef.meta?.noPadding
                      }
                      reducedPadding={cell.column.columnDef.meta?.reducedPadding}
                      hasTextOverflow={cell.column.columnDef.meta?.textOverflow}
                      hasClickHandler={!!rowConfig?.onClickRow}
                      cellWidth={cell.column.getSize()}
                      cellAlign={cell.column.columnDef.meta?.align}
                      isLastRow={rowIndex === rows.length - 1}
                    >
                      {cell.getIsAggregated() && cell.column.columnDef.aggregatedCell
                        ? flexRender(cell.column.columnDef.aggregatedCell, cell.getContext())
                        : flexRender(cell.column.columnDef.cell, cell.getContext())}
                    </StyledBodyCell>
                  );
                })}
                {subRowConfig && (
                  <StyledBodyCell
                    sx={{ width: SUB_ROW_EXPAND_COLUMN_WIDTH, padding: 0 }}
                    isLastRow={rowIndex === rows.length - 1}
                  />
                )}
              </StyledBodyRow>
            );
          })}

          {emptyGroupValues.map((groupValue) => {
            const config = groupingConfig?.groupConfigs?.find((label) => label.id === groupValue.id) ?? {
              id: String(groupValue),
              name: String(groupValue),
            };

            return (
              config.alwaysShow && (
                <StyledGroupRow key={`empty-group-${groupValue.id}`}>
                  <StyledGroupCell colSpan={columns.length}>
                    {groupingConfig?.renderGroupRow?.({
                      row: null,
                      colSpan: columns.length,
                      groupValue,
                      config,
                      leafRows: [],
                    })}
                  </StyledGroupCell>
                </StyledGroupRow>
              )
            );
          })}

          {isLoading && !isFetchingNextPage && (
            <TableRow>
              <StyledLoadingOverlayCell colSpan={columns.length}>
                <CircularProgress />
              </StyledLoadingOverlayCell>
            </TableRow>
          )}

          {isFetchingNextPage && (
            <TableRow sx={{ '&:hover': { background: 'none' }, cursor: 'auto' }}>
              <TableCell colSpan={columns.length} sx={{ textAlign: 'center', border: 'none' }}>
                <CircularProgress size={35} />
              </TableCell>
            </TableRow>
          )}

          {onScrollEnd && !isLoading && !isFetchingNextPage && data.length > 0 && (
            <TableRow ref={onScrollEnd} sx={{ height: 1, '&:hover': { background: 'none' }, cursor: 'auto' }}>
              <TableCell colSpan={columns.length} sx={{ border: 'none', padding: 0, height: 1 }} />
            </TableRow>
          )}

          {data.length === 0 && !isLoading && !isError && (
            <TableRow>
              <TableCell colSpan={columns.length} sx={{ border: 'none' }}>
                No records found
              </TableCell>
            </TableRow>
          )}

          {data.length === 0 && !isLoading && isError && (
            <TableRow>
              <TableCell colSpan={columns.length} sx={{ border: 'none' }}>
                Error fetching data. Please refresh page and try again.
              </TableCell>
            </TableRow>
          )}
        </TableBody>
        {showFooter && (
          <TableFooter>
            {table.getFooterGroups().map((row) => (
              <TableRow key={row.id}>
                {row.headers.map((header) => (
                  <StyledFooterCell key={header.id}>
                    {header.isPlaceholder ? null : flexRender(header.column.columnDef.footer, header.getContext())}
                  </StyledFooterCell>
                ))}
              </TableRow>
            ))}
          </TableFooter>
        )}
      </Table>
    </TableContainer>
  );
};
