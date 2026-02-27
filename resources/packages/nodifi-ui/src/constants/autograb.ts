import { GridColDef } from '@mui/x-data-grid';

export const valuationColumns: GridColDef[] = [
  {
    field: 'key',
    headerName: '',
    sortable: false,
    resizable: false,
    minWidth: 130,
    headerClassName: 'autograb-valuation-table-header',
  },
  {
    field: 'valuation',
    headerName: 'Valuation',
    headerAlign: 'right',
    sortable: false,
    resizable: false,
    flex: 1,
    align: 'right',
    headerClassName: 'autograb-valuation-table-header',
  },
  {
    field: 'retail',
    headerName: 'Retail',
    headerAlign: 'right',
    resizable: false,
    sortable: false,
    flex: 1,
    align: 'right',
    headerClassName: 'autograb-valuation-table-header',
  },
];

export const AUTOGRAB_LOGO = `${import.meta.env.VITE_S3_URL}/img/autograb.svg`;
