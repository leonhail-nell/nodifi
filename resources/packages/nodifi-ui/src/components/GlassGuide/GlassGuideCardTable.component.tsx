import { DataGrid, gridClasses } from '@mui/x-data-grid';
import { getTradeValues } from '@nodifi/utils';
import { columns } from '../../constants/glassesGuide';

export const GlassGuideCardTable = ({
  autoDetails,
  kilometerAdjustment,
  loading = false,
}: {
  autoDetails: App.Data.GlassGuide.AutoDetailsData;
  kilometerAdjustment?: App.Data.GlassGuide.KilometersAdjustmentData;
  loading?: boolean;
}) => {
  return (
    <DataGrid
      rows={getTradeValues(autoDetails, kilometerAdjustment)}
      autoHeight
      columns={columns}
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
        '.glass-guide-data-table-header': (theme) => ({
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
        // Disable cell click border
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
