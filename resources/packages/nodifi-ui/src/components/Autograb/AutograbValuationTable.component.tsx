import { DataGrid, gridClasses } from '@mui/x-data-grid';
import { getTradeValues } from '@nodifi/utils';
import { valuationColumns } from '../../constants/autograb';

export const AutograbValuationTable = ({
  valuation,
  baseValuation,
  loading = false,
}: {
  valuation?: App.Autograb.Data.ValuationPredictionData;
  baseValuation?: App.Autograb.Data.ValuationPredictionData;
  loading?: boolean;
}) => {
  return (
    <DataGrid
      rows={getTradeValues(valuation, baseValuation)}
      autoHeight
      columns={valuationColumns}
      hideFooterPagination
      disableColumnMenu
      disableColumnFilter
      disableColumnSelector
      sortingMode={'server'}
      rowSelection={false}
      hideFooter
      loading={loading}
      sx={{
        width: '100%',
        border: 0,
        borderColor: 'primary.light',
        '& .MuiDataGrid-row:hover': {
          bgcolor: 'transparent',
        },
        '.autograb-valuation-table-header': (theme) => ({
          backgroundColor: theme.palette.grey[100],
          fontWeight: 600,
          fontSize: '0.86rem',
          color: theme.palette.text.primary,
        }),
        '& .MuiDataGrid-columnHeaderTitle': {
          fontWeight: 600,
        },
        font: 'inherit',
        fontSize: '0.86rem',
        [`& .${gridClasses.cell}:focus, & .${gridClasses.cell}:focus-within`]: {
          outline: 'none',
        },
        [`& .${gridClasses.columnHeader}:focus, & .${gridClasses.columnHeader}:focus-within`]: {
          outline: 'none',
        },
      }}
    />
  );
};
