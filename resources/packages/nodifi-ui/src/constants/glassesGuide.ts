import { GridColDef } from '@mui/x-data-grid';

export const columns: GridColDef[] = [
  {
    field: 'key',
    headerName: '',
    sortable: false,
    resizable: false,
    minWidth: 130,
    headerClassName: 'glass-guide-data-table-header',
  },
  {
    field: 'tradeLow',
    headerName: 'Trade Low',
    headerAlign: 'right',
    sortable: false,
    resizable: false,
    flex: 1,
    align: 'right',
    headerClassName: 'glass-guide-data-table-header',
  },
  {
    field: 'trade',
    headerName: 'Trade',
    headerAlign: 'right',
    resizable: false,
    sortable: false,
    flex: 1,
    align: 'right',
    headerClassName: 'glass-guide-data-table-header',
  },
  {
    field: 'retailValue',
    headerName: 'Trade High',
    headerAlign: 'right',
    resizable: false,
    sortable: false,
    flex: 1,
    align: 'right',
    headerClassName: 'glass-guide-data-table-header',
  },
];
